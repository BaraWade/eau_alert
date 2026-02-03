<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::table('signalements', function (Blueprint $table) {
        $table->enum('statut', ['en_attente', 'en_cours', 'resolu', 'annule'])
              ->default('en_attente')
              ->change();
    });
}

public function down()
{
    Schema::table('signalements', function (Blueprint $table) {
        $table->enum('statut', ['en_attente'])->default('en_attente')->change();
    });
}

};
