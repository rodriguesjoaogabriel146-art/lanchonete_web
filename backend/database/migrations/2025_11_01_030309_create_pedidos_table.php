<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pedidos', function (Blueprint $table) {
            $table->id();
            $table->string('cliente');
            $table->string('telefone')->nullable();
            $table->string('contato')->nullable();
            $table->string('endereco')->nullable();
            $table->decimal('total', 10, 2)->default(0);
            $table->string('origem')->default('whatsapp');

            // status_id deve ser unsignedBigInteger
            // Se quiser valor default, coloque um id válido (ex: 1)
            $table->unsignedBigInteger('status_id')->default(1);

            $table->string('instancia')->nullable();

            $table->timestamps();

            // Foreign key para status
            $table->foreign('status_id')->references('id')->on('status');
        });
    }


    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('pedidos');
    }
};
