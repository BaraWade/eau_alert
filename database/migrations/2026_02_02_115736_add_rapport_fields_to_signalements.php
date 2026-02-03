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
        Schema::table('signalements', function (Blueprint $table) {
            // Vérifier si les colonnes n'existent pas déjà avant de les ajouter
            if (!Schema::hasColumn('signalements', 'temps_passe')) {
                $table->decimal('temps_passe', 5, 2)
                      ->nullable()
                      ->after('statut')
                      ->comment('Durée de l\'intervention en heures');
            }
            
            if (!Schema::hasColumn('signalements', 'rapport_observations')) {
                $table->text('rapport_observations')
                      ->nullable()
                      ->after('temps_passe')
                      ->comment('Observations du rapport d\'intervention');
            }
            
            if (!Schema::hasColumn('signalements', 'rapport_fichier')) {
                $table->string('rapport_fichier')
                      ->nullable()
                      ->after('rapport_observations')
                      ->comment('Chemin du fichier joint au rapport');
            }
            
            if (!Schema::hasColumn('signalements', 'date_resolution')) {
                $table->timestamp('date_resolution')
                      ->nullable()
                      ->after('rapport_fichier')
                      ->comment('Date et heure de résolution');
            }
            
            if (!Schema::hasColumn('signalements', 'rapport_visible_admin')) {
                $table->boolean('rapport_visible_admin')
                      ->default(false)
                      ->after('date_resolution')
                      ->comment('Le rapport est-il visible par l\'admin?');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('signalements', function (Blueprint $table) {
            // Supprimer uniquement les colonnes que nous avons ajoutées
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
};