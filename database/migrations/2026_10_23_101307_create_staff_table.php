
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('staff')) {
            Schema::create('staff', function (Blueprint $table) {
                $table->id();
                $table->string('nama', 100);
                $table->string('posisi', 100);
                $table->string('area', 100);
                $table->string('detail', 255);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        // Tabel staff sudah ada sebelumnya.
        // Tidak dihapus agar data lama tetap aman.
    }
};