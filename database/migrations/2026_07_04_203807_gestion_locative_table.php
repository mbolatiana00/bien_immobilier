<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('owners', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('phone');
            $table->string('email')->nullable();
            $table->string('cin')->unique()->comment('Carte d\'Identité Nationale');
            $table->string('address')->nullable();
            $table->string('commune')->nullable();
            $table->string('fokontany')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('properties', function (Blueprint $table) {
            $table->id();
            $table->foreignId('owner_id')->constrained('owners')->cascadeOnDelete();
            $table->string('title');
            $table->enum('type', ['appartement', 'maison', 'terrain', 'bureau', 'commerce', 'entrepot'])
                  ->default('appartement');
            $table->string('address');
            $table->string('commune')->nullable();
            $table->string('fokontany')->nullable();
            $table->decimal('surface_m2', 8, 2)->nullable();
            $table->unsignedTinyInteger('rooms')->nullable();
            $table->unsignedTinyInteger('bathrooms')->nullable();
            $table->decimal('rent_amount', 14, 2)->comment('Montant loyer en Ariary');
            $table->string('currency', 3)->default('MGA');
            $table->enum('status', ['disponible', 'loue', 'maintenance', 'indisponible'])
                  ->default('disponible');
            $table->text('description')->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['status', 'type']);
        });

        Schema::create('property_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('property_id')->constrained('properties')->cascadeOnDelete();
            $table->string('path');
            $table->boolean('is_primary')->default(false);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('tenants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('phone');
            $table->string('email')->nullable();
            $table->string('cin')->unique()->comment('Carte d\'Identité Nationale');
            $table->string('address')->nullable();
            $table->string('emergency_contact_name')->nullable();
            $table->string('emergency_contact_phone')->nullable();
            $table->string('profession')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('contracts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('property_id')->constrained('properties')->cascadeOnDelete();
            $table->foreignId('tenant_id')->constrained('tenants')->cascadeOnDelete();
            $table->string('reference')->unique()->comment('Ex: CTR-2026-0001');
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->decimal('rent_amount', 14, 2);
            $table->decimal('deposit_amount', 14, 2)->default(0);
            $table->enum('payment_frequency', ['mensuel', 'trimestriel', 'semestriel', 'annuel'])
                  ->default('mensuel');
            $table->unsignedTinyInteger('payment_due_day')->default(5)
                  ->comment('Jour du mois où le loyer est dû');
            $table->enum('status', ['actif', 'termine', 'resilie', 'en_attente'])
                  ->default('en_attente');
            $table->timestamp('signed_at')->nullable();
            $table->string('document_path')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['status']);
        });

        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('contract_id')->constrained('contracts')->cascadeOnDelete();
            $table->decimal('amount', 14, 2);
            $table->date('due_date');
            $table->date('paid_date')->nullable();
            $table->enum('method', ['especes', 'mobile_money', 'virement', 'cheque'])
                  ->nullable();
            $table->enum('status', ['en_attente', 'paye', 'retard', 'annule', 'partiel'])
                  ->default('en_attente');
            $table->string('reference')->nullable()->comment('Référence transaction / reçu');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['contract_id', 'status']);
            $table->index('due_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
        Schema::dropIfExists('contracts');
        Schema::dropIfExists('tenants');
        Schema::dropIfExists('property_images');
        Schema::dropIfExists('properties');
        Schema::dropIfExists('owners');
    }
};