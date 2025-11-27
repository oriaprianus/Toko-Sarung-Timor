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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            // $table->integer('admin_id');
            $table->string('nama');
            $table->string('gambar');
            $table->integer('harga');
            $table->integer('stok');
            $table->text('keterangan');
            $table->timestamps();

            //  membuat foreigkey admin _id
            //  $table->unsignedBigInteger('admin_id');
            // $table->foreign('admin_id')->references(id)->('sers');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
