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
Schema::create('tickets', function (Blueprint $table) {
    $table->id();
    // Menghubungkan tiket ini ke tabel 'events'. 
    // onDelete('cascade') artinya: kalau acaranya dihapus, tiketnya otomatis ikut terhapus biar gak nyampah.
    $table->foreignId('event_id')->constrained('events')->onDelete('cascade');
    
    $table->string('attendee_name'); // Nama peserta
    $table->string('attendee_email'); // Email peserta
    
    // Kode unik untuk isi QR Code. 'unique()' mencegah ada 2 tiket dengan kode yang sama!
    $table->string('ticket_code')->unique(); 
    
    // Status tiket: false = belum hadir, true = sudah check-in
    $table->boolean('is_checked_in')->default(false); 
    
    // Kapan tiket ini di-scan? Awalnya null (kosong) karena belum dipakai.
    $table->timestamp('checked_in_at')->nullable(); 
    
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};
