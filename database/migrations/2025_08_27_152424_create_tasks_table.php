<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Pastikan tabel 'company' ada sebelum mencoba menambah kolom
        Schema::table('company', function (Blueprint $table) {
            // Menambahkan kolom 'user_identifier' sebagai string setelah kolom 'alamat_perusahaan'.
            // Kolom ini akan diindeks untuk pencarian yang lebih cepat.
            // Bisa berupa `nullable()` jika perusahaan tidak selalu terikat dengan user,
            // tetapi asumsikan ini wajib sesuai dengan logika yang ada.
            if (!Schema::hasColumn('company', 'user_identifier')) {
                $table->string('user_identifier')->after('alamat_perusahaan')->index();
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Metode ini digunakan untuk mengembalikan perubahan migrasi.
        // Menghapus kolom 'user_identifier' jika migrasi di-rollback.
        Schema::table('company', function (Blueprint $table) {
            if (Schema::hasColumn('company', 'user_identifier')) {
                $table->dropColumn('user_identifier');
            }
        });
    }
};
