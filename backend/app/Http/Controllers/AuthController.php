<?php

namespace App\Http\Controllers;

use App\Mail\SendMailResetPassword;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function user(Request $request)
    {
        // Log::info('Auth check', [
        //     'auth_check' => Auth::check(),
        //     'auth_id' => Auth::id(),
        //     'auth_user' => Auth::user(),
        // ]);

        $user = $request->user();
        return $user;
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        // Verifica se o usuário existe e a senha confere
        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        // Cria token via Passport
        $token = $user->createToken('API Token')->accessToken;

        Log::info('Usuário logou com sucesso', [
            'user_id' => $user->id,
            'email' => $user->email,
            'ip' => $request->ip(),           // registra IP
            'user_agent' => $request->userAgent(), // registra navegador/cliente
        ]);

        return response()->json([
            'user' => $user,
            'access_token' => $token,
        ]);
    }

    public function logout(Request $request)
    {
        $user = $request->user();

        if ($user) {
            Log::info('Logout realizado', [
                'user_id' => $user->id,
                'email' => $user->email,
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'token_id' => $user->token()->id, // opcional, registra qual token foi revogado
            ]);

            // Revoga o token do usuário
            $user->token()->revoke();

            return response()->json(['message' => 'Logout realizado com sucesso.'], 200);
        }

        Log::warning('Logout tentado sem usuário autenticado', [
            'ip' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return response()->json(['error' => 'Usuário não autenticado'], 401);
    }

    public function rememberPassword(Request $request)
    {
        $user = User::where('email', $request->email)->first();

        if (isset($user)) {
            $user->token_reset = Str::random(100);
            $user->token_reset_created_at = Carbon::now();
            $user->save();

            Mail::to($user->email)
                ->send(new SendMailResetPassword($user->name, $user->token_reset));

            return response()->json(['message' => 'E-mail enviado com instruções.'], 200);
        } else {
            return response()->json(['message' => 'Cadastro não localizado.'], 406);
        }
    }

    public function resetPassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'token' => 'required|string',
            'password' => [
                'required',
                'string',
                'min:8',              // mínimo 8 caracteres
                'confirmed',          // precisa existir o campo password_confirmation e ser igual
                'regex:/[0-9]/',      // pelo menos um número
                'regex:/[@$!%*?&#]/'  // pelo menos um caractere especial
            ],
        ], [
            'password.regex' => 'A senha deve conter letras, números e caracteres especiais.',
            'password.confirmed' => 'A confirmação da senha não confere.',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $user = User::where('token_reset', $request->token)->first();

        if (!$user) {
            return response()->json(['message' => 'Link expirado, gere um novo link de recuperação de senha.'], 406);
        }

        $user->password = Hash::make($request->password);
        $user->token_reset = null;
        $user->token_reset_created_at = null;
        $user->save();

        return response()->json(['message' => 'Nova senha definida com sucesso!'], 200);
    }
}