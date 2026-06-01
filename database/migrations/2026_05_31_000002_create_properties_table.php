<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('properties', function (Blueprint $table) {
            $table->id();
            $table->string('nama_property');
            $table->string('group')->nullable();
            $table->decimal('lebar', 8, 2);
            $table->decimal('panjang', 8, 2);
            $table->json('hadap');
            $table->enum('tipe', ['Ruko', 'Villa']);
            $table->decimal('tingkat', 5, 1);
            $table->bigInteger('price');
            $table->boolean('carport')->default(false);
            $table->enum('status', ['In Stock', 'Sold Out']);
            $table->enum('siap', ['Siap Huni', 'Siap Kosong', 'Siap Huni Renovasi']);
            $table->string('maps_link')->nullable();
            $table->json('kawasan');
            $table->string('unit')->nullable();
            $table->boolean('featured')->default(false);
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('properties');
    }
};
