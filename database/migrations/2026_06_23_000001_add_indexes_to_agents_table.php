<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('agents', function (Blueprint $table) {
            // Index sur la colonne cabinet pour optimiser les requêtes de scoping
            $table->index('cabinet');
            // Index sur matricule pour les recherches fréquentes
            $table->index('matricule');
            // Index composite pour les recherches par cabinet et nom
            $table->index(['cabinet', 'nom']);
        });
    }

    public function down(): void
    {
        Schema::table('agents', function (Blueprint $table) {
            $table->dropIndex(['cabinet']);
            $table->dropIndex(['matricule']);
            $table->dropIndex(['cabinet', 'nom']);
        });
    }
};
