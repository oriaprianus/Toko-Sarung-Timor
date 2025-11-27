<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddDefaultStatusToPesananDetailsTable extends Migration
{
  /**
   * Run the migrations.
   */
  public function up(): void
  {
    Schema::table('pesanan_details', function (Blueprint $table) {
      $table->string('status')->default('Diproses')->change();
    });
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    Schema::table('pesanan_details', function (Blueprint $table) {
      $table->string('status')->default(null)->change();
    });
  }
}
