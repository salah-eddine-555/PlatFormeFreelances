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
        Schema::create('missions', function (Blueprint $table) {
            $table->id();
            $table->string('titre');
            $table->string('description');
            $table->string('budget');
            $table->string('duree'); 
            $table->string('technologie');
            $table->enum('type', ['web', 'mobile', 'desktop']);
            $table->enum('statut', ['ouverte', 'en cour', 'terminee', 'annulee'])->default('ouverte'); 

            $table->foreignId('profile_client_id')->constrained('profile_clients')
                  ->cascadeOnDelete();
            $table->timestamps();
        });
    }
    

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('missions');
    }
};
