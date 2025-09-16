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
        Schema::create('manlan_member', function (Blueprint $table) {
            $table->increments('id_member');
            $table->string('gambar', 50);
            $table->string('nama', 25);
            $table->string('status', 25);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('manlan_member');
    }
};
