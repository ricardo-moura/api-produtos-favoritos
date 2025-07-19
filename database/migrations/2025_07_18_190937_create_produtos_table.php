<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('produtos', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('produto_externo_id');
            $table->string('titulo');
            $table->float('preco', 8, 2);
            $table->text('descricao');
            $table->string('categoria');
            $table->string('image');
            $table->float('taxa_avaliacao', 3, 1);
            $table->integer('quantidade_avaliacao');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('produtos');
    }
};
