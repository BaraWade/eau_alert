<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('signalements', function (Blueprint $table) {
            $table->string('nom')->after('type');
            $table->string('email')->after('nom');
            $table->string('telephone')->nullable()->after('email');
            $table->string('adresse')->nullable()->after('telephone');
            $table->string('ville')->nullable()->after('adresse');
            $table->string('region')->nullable()->after('ville');
        });
    }

    public function down()
    {
        Schema::table('signalements', function (Blueprint $table) {
            $table->dropColumn(['nom', 'email', 'telephone', 'adresse', 'ville', 'region']);
        });
    }
    
};
