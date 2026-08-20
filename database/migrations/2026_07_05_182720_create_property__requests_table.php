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
        Schema::create('property__requests', function (Blueprint $table) {
            $table->id();
            $table->string('reference')->unique(); // DOS-2026-0001
            $table->foreignId('client_id')->constrained('clients')->cascadeOnDelete();
            $table->foreignId('property_id')->constrained('properties')->cascadeOnDelete();
            $table->enum('status', [
                'en_attente',        // dossier déposé, pas encore traité
                'visite_planifiee',  // une visite a été programmée
                'dossier_valide',    // dossier accepté par l'agence
                'refuse',            // dossier refusé
                'contrat_signe',     // converti en contrat (le client devient tenant)
            ])->default('en_attente');
            $table->text('message')->nullable();      // message initial du client
            $table->dateTime('visit_date')->nullable();
            $table->text('admin_notes')->nullable();   // notes internes admin, pas visibles au client
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('property__requests');
    }
};
