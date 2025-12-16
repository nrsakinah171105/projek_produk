<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('produk', function (Blueprint $table) {
            if (!Schema::hasColumn('produk', 'kode_produk')) {
                $table->string('kode_produk')->unique()->after('id');
            }

            if (!Schema::hasColumn('produk', 'nama_produk')) {
                $table->string('nama_produk')->after('kode_produk');
            }

            if (!Schema::hasColumn('produk', 'harga')) {
                $table->string('harga')->after('nama_produk');
            }

            if (!Schema::hasColumn('produk', 'deskripsi')) {
                $table->string('deskripsi')->after('harga');
            }
        });
    }

    public function down(): void
    {
        Schema::table('produk', function (Blueprint $table) {
            $table->dropColumn(['kode_produk', 'nama_produk', 'harga', 'deskripsi']);
        });
    }
};
