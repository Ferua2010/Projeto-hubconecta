<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('catalog_items', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->text('description')->nullable();
            $table->string('type', 10);                 // produto | servico
            $table->string('category', 60);
            $table->decimal('price', 10, 2);
            $table->string('status', 10)->default('ativo'); // ativo | inativo
            $table->unsignedSmallInteger('duration_minutes')->nullable(); // serviços
            $table->unsignedInteger('stock')->nullable();                 // produtos
            $table->timestamps();
            $table->index(['type', 'category']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('catalog_items');
    }
};
