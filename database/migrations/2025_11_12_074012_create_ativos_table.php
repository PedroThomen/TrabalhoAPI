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
    Schema::create('ativos', function (Blueprint $table) {
        $table->id();
        $table->string('nome');
        $table->decimal('valor_contabil', 10, 2);
        $table->decimal('latitude_distribuicao', 10, 7);
        $table->decimal('longitude_distribuicao', 10, 7);
        $table->foreignId('colaborador_id')->constrained('colaboradores')->cascadeOnDelete();
        $table->enum('status', ['NOVO', 'EM_USO', 'MANUTENCAO'])->default('NOVO');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ativos');
    }
};