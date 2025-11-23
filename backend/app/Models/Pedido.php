<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pedido extends Model
{
    use HasFactory;

    protected $fillable = [
        'cliente',
        'telefone',
        'contato',
        'endereco',
        'total',
        'origem',
        'status_id',
        'instancia',
    ];

    public function itens()
    {
        return $this->hasMany(PedidoItem::class);
    }

    public function status()
    {
        return $this->belongsTo(Status::class, 'status_id');
    }
}
