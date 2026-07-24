<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('productos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('categoria_id')->constrained('categorias')->cascadeOnDelete();
            $table->string('nombre', 120);
            $table->string('descripcion', 400)->nullable();
            $table->decimal('precio', 8, 2)->default(0);
            $table->string('imagen', 255)->nullable();
            $table->integer('calorias')->nullable();
            $table->string('proteina', 10)->nullable();
            $table->string('carbos', 10)->nullable();
            $table->string('grasas', 10)->nullable();
            $table->string('tag', 40)->nullable();
            $table->boolean('disponible')->default(true);
            $table->integer('stock')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('productos');
    }
};
