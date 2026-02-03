<?php
// database/migrations/2026_02_02_115736_add_rapport_fields_to_signalements.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Vérifier si la table signalements existe
        if (Schema::hasTable('signalements')) {
            Schema::table('signalements', function (Blueprint $table) {
                // Ajouter les colonnes seulement si elles n'existent pas
                if (!Schema::hasColumn('signalements', 'temps_passe')) {
                    $table->decimal('temps_passe', 5, 2)
                          ->nullable()
                          ->comment('Durée de l\'intervention en heures');
                }
                
                if (!Schema::hasColumn('signalements', 'rapport_observations')) {
                    $table->text('rapport_observations')
                          ->nullable()
                          ->comment('Observations du rapport d\'intervention');
                }
                
                if (!Schema::hasColumn('signalements', 'rapport_fichier')) {
                    $table->string('rapport_fichier')
                          ->nullable()
                          ->comment('Chemin du fichier joint au rapport');
                }
                
                if (!Schema::hasColumn('signalements', 'date_resolution')) {
                    $table->timestamp('date_resolution')
                          ->nullable()
                          ->comment('Date et heure de résolution');
                }
                
                if (!Schema::hasColumn('signalements', 'rapport_visible_admin')) {
                    $table->boolean('rapport_visible_admin')
                          ->default(false)
                          ->comment('Le rapport est-il visible par l\'admin?');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('signalements')) {
            Schema::table('signalements', function (Blueprint $table) {
                // Supprimer les colonnes
                $columns = [
                    'temps_passe',
                    'rapport_observations', 
                    'rapport_fichier',
                    'date_resolution',
                    'rapport_visible_admin'
                ];
                
                foreach ($columns as $column) {
                    if (Schema::hasColumn('signalements', $column)) {
                        $table->dropColumn($column);
                    }
                }
            });
        }
    }
};