<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        // Vérifie si la migration problématique n'est pas déjà marquée
        $exists = DB::table('migrations')
            ->where('migration', '2026_01_28_165037_create_users_table')
            ->exists();
            
        if (!$exists) {
            DB::table('migrations')->insert([
                'migration' => '2026_01_28_165037_create_users_table',
                'batch' => 4
            ]);
            echo "Migration 2026_01_28_165037_create_users_table marquée comme exécutée.\n";
        } else {
            echo "Migration déjà marquée comme exécutée.\n";
        }
    }

    public function down()
    {
        // Optionnel : tu peux supprimer l'entrée si besoin
        DB::table('migrations')
            ->where('migration', '2026_01_28_165037_create_users_table')
            ->delete();
    }
};