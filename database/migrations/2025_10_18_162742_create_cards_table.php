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
        Schema::create('cards', function (Blueprint $table) {
            $table->id(); #unsigned begint
            $table->string('name'); #varchar(255)
            $table->string('Type'); #varchar(255)
            $table->boolean('is_Lendary')->default(false); #tinyint(1)
            $table->decimal('size', 6, 2); #9.999,99
            $table->decimal('Attack', 6, 2); #decimal(6,2)
            $table->decimal('Defense', 6, 2); #decimal(6,2)
            $table->decimal('Special_Attack', 6, 2); #decimal(6,2)
            $table->decimal('Special_Defense', 6, 2); #decimal(6,2)
            $table->decimal('Speed', 6, 2); #decimal(6,2)
            $table->timestamps(); #timestamp
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cards');
    }
};
