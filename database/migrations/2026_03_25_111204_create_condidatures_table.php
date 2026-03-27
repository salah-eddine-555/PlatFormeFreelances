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
        Schema::create('condidatures', function (Blueprint $table) {
            $table->id();
            $table->text('lettre_motivation');
            $table->string('tarif');
            $table->boolean('statut')->default(false);
        
            $table->foreignId('mission_id')
                  ->constrained('missions')
                  ->onDelete('cascade');
        
            $table->foreignId('profile_freelance_id')
                  ->constrained('profile_freelances')
                  ->onDelete('cascade');
                    $table->timestamps();
                });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('condidatures');
    }
};
