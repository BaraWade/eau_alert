public function up()
{
    Schema::table('signalements', function (Blueprint $table) {
        $table->text('commentaire_annulation')->nullable()->after('statut');
        // Ajoutez aussi cette colonne si elle n'existe pas
        $table->text('rapport_observations')->nullable()->after('commentaire_annulation');
        $table->decimal('temps_passe', 5, 2)->nullable()->after('rapport_observations');
        $table->string('rapport_fichier')->nullable()->after('temps_passe');
        $table->boolean('rapport_visible_admin')->default(false)->after('rapport_fichier');
        $table->timestamp('date_resolution')->nullable()->after('rapport_visible_admin');
    });
}

public function down()
{
    Schema::table('signalements', function (Blueprint $table) {
        $table->dropColumn([
            'commentaire_annulation',
            'rapport_observations',
            'temps_passe',
            'rapport_fichier',
            'rapport_visible_admin',
            'date_resolution'
        ]);
    });
}