<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migration.
     */
    public function up(): void
    {
        Schema::create('items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->enum('type', ['lost', 'found']);
            $table->string('title');
            $table->text('description');
            $table->enum('category', [
                'Elektronik',
                'Dokumen',
                'Aksesoris',
                'Pakaian',
                'Kartu Identitas',
                'Lainnya',
            ]);
            $table->string('location');
            $table->enum('status', ['active', 'resolved', 'closed'])->default('active');
            $table->timestamps();
        });
    }

    /**
     * Batalkan migration.
     */
    public function down(): void
    {
        Schema::dropIfExists('items');
    }
};
