<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Signalement extends Model
{
    protected $fillable = [
        'type',
        'description',
        'image',
        'statut',
        'latitude',
        'longitude',
        'nom',
        'email',
        'telephone',
        'adresse',
        'ville',
        'region',
        'agent_id',
        // Nouvelles colonnes pour le rapport
        'temps_passe',
        'rapport_observations',
        'rapport_fichier',
        'date_resolution',
        'rapport_visible_admin',
        'commentaire_agent'
    ];

    /**
     * Relation avec l'agent assigné
     */
    public function agent()
    {
        return $this->belongsTo(User::class, 'agent_id');
    }

    /**
     * Relation avec l'utilisateur qui a créé le signalement (si applicable)
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Cast des dates et types
     */
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'date_resolution' => 'datetime',
        'temps_passe' => 'float',
        'rapport_visible_admin' => 'boolean',
        'latitude' => 'float',
        'longitude' => 'float'
    ];

    /**
     * Scopes pour les différents statuts
     */
    public function scopeEnAttente($query)
    {
        return $query->where('statut', 'en_attente');
    }

    public function scopeEnCours($query)
    {
        return $query->where('statut', 'en_cours');
    }

    public function scopeResolus($query)
    {
        return $query->where('statut', 'resolu');
    }

    public function scopeAnnules($query)
    {
        return $query->where('statut', 'annule');
    }

    /**
     * Scope pour les signalements non assignés
     */
    public function scopeNonAssignes($query)
    {
        return $query->whereNull('agent_id');
    }

    /**
     * Scope pour les signalements assignés
     */
    public function scopeAssignes($query)
    {
        return $query->whereNotNull('agent_id');
    }

    /**
     * Scope pour les signalements avec rapport
     */
    public function scopeAvecRapport($query)
    {
        return $query->whereNotNull('rapport_observations')
                    ->where('rapport_visible_admin', true);
    }

    /**
     * Scope pour les signalements sans rapport
     */
    public function scopeSansRapport($query)
    {
        return $query->whereNull('rapport_observations')
                    ->orWhere('rapport_visible_admin', false);
    }

    /**
     * Méthodes d'accesseur
     */
    
    /**
     * Obtenir le nom complet du type
     */
    public function getTypeCompletAttribute()
    {
        $types = [
            'dechets' => 'Déchets',
            'nids' => 'Nids de poule',
            'eclairage' => 'Éclairage public',
            'voirie' => 'Voirie',
            'eau' => 'Problème d\'eau',
            'electricite' => 'Problème électrique',
            'autre' => 'Autre',
        ];

        return $types[$this->type] ?? ucfirst($this->type);
    }

    /**
     * Obtenir le statut formaté
     */
    public function getStatutFormatteAttribute()
    {
        $statuts = [
            'en_attente' => 'En attente',
            'en_cours' => 'En cours',
            'resolu' => 'Résolu',
            'annule' => 'Annulé',
        ];

        return $statuts[$this->statut] ?? ucfirst($this->statut);
    }

    /**
     * Obtenir la couleur du statut
     */
    public function getCouleurStatutAttribute()
    {
        $couleurs = [
            'en_attente' => 'warning',
            'en_cours' => 'primary',
            'resolu' => 'success',
            'annule' => 'danger',
        ];

        return $couleurs[$this->statut] ?? 'secondary';
    }

    /**
     * Obtenir l'URL de l'image
     */
    public function getImageUrlAttribute()
    {
        if ($this->image) {
            return asset('storage/' . $this->image);
        }
        
        return asset('storage/defaults/signalement-default.jpg');
    }

    /**
     * Obtenir l'URL du fichier de rapport
     */
    public function getRapportFichierUrlAttribute()
    {
        if ($this->rapport_fichier) {
            return asset('storage/' . $this->rapport_fichier);
        }
        
        return null;
    }

    /**
     * Vérifier si le signalement est en attente
     */
    public function getEstEnAttenteAttribute()
    {
        return $this->statut === 'en_attente';
    }

    /**
     * Vérifier si le signalement est en cours
     */
    public function getEstEnCoursAttribute()
    {
        return $this->statut === 'en_cours';
    }

    /**
     * Vérifier si le signalement est résolu
     */
    public function getEstResoluAttribute()
    {
        return $this->statut === 'resolu';
    }

    /**
     * Vérifier si le signalement est annulé
     */
    public function getEstAnnuleAttribute()
    {
        return $this->statut === 'annule';
    }

    /**
     * Vérifier si le signalement est assigné
     */
    public function getEstAssigneAttribute()
    {
        return !is_null($this->agent_id);
    }

    /**
     * Vérifier si le signalement a un rapport
     */
    public function getEstAvecRapportAttribute()
    {
        return !empty($this->rapport_observations);
    }

    /**
     * Vérifier si le rapport est visible par l'admin
     */
    public function getEstRapportVisibleAdminAttribute()
    {
        return $this->rapport_visible_admin === true;
    }

    /**
     * Obtenir les coordonnées sous forme de tableau
     */
    public function getCoordonneesAttribute()
    {
        if ($this->latitude && $this->longitude) {
            return [
                'latitude' => $this->latitude,
                'longitude' => $this->longitude
            ];
        }
        
        return null;
    }

    /**
     * Formater l'adresse complète
     */
    public function getAdresseCompleteAttribute()
    {
        $parts = [];
        
        if ($this->adresse) $parts[] = $this->adresse;
        if ($this->ville) $parts[] = $this->ville;
        if ($this->region) $parts[] = $this->region;
        
        return implode(', ', $parts);
    }

    /**
     * Obtenir la description tronquée
     */
    public function getDescriptionCourteAttribute($length = 100)
    {
        if (strlen($this->description) <= $length) {
            return $this->description;
        }
        
        return substr($this->description, 0, $length) . '...';
    }

    /**
     * Obtenir le rapport tronqué
     */
    public function getRapportCourtAttribute($length = 150)
    {
        if (!$this->rapport_observations) {
            return null;
        }
        
        if (strlen($this->rapport_observations) <= $length) {
            return $this->rapport_observations;
        }
        
        return substr($this->rapport_observations, 0, $length) . '...';
    }

    /**
     * Obtenir le temps passé formaté
     */
    public function getTempsPasseFormateAttribute()
    {
        if (!$this->temps_passe) {
            return 'Non spécifié';
        }
        
        $heures = floor($this->temps_passe);
        $minutes = round(($this->temps_passe - $heures) * 60);
        
        if ($minutes == 0) {
            return $heures . ' heure' . ($heures > 1 ? 's' : '');
        }
        
        if ($heures == 0) {
            return $minutes . ' minute' . ($minutes > 1 ? 's' : '');
        }
        
        return $heures . 'h' . str_pad($minutes, 2, '0', STR_PAD_LEFT);
    }

    /**
     * Obtenir la date de résolution formatée
     */
    public function getDateResolutionFormateeAttribute()
    {
        if (!$this->date_resolution) {
            return 'Non résolu';
        }
        
        return $this->date_resolution->format('d/m/Y à H:i');
    }

    /**
     * Obtenir la durée depuis la création
     */
    public function getDureeDepuisCreationAttribute()
    {
        return $this->created_at->diffForHumans();
    }

    /**
     * Obtenir la durée depuis la résolution
     */
    public function getDureeDepuisResolutionAttribute()
    {
        if (!$this->date_resolution) {
            return null;
        }
        
        return $this->date_resolution->diffForHumans();
    }

    /**
     * Vérifier si le rapport peut être modifié
     */
    public function getPeutModifierRapportAttribute()
    {
        // Le rapport ne peut être modifié que si le signalement n'est pas résolu
        return $this->statut !== 'resolu';
    }

    /**
     * Vérifier si le statut peut être changé
     */
    public function getPeutChangerStatutAttribute()
    {
        // Le statut ne peut être changé que si le signalement n'est pas résolu
        return $this->statut !== 'resolu';
    }

    /**
     * Méthodes de mutation
     */
    
    /**
     * Définir le type en minuscules
     */
    public function setTypeAttribute($value)
    {
        $this->attributes['type'] = strtolower($value);
    }

    /**
     * Définir le statut en minuscules
     */
    public function setStatutAttribute($value)
    {
        $this->attributes['statut'] = strtolower($value);
    }

    /**
     * Définir l'email en minuscules
     */
    public function setEmailAttribute($value)
    {
        $this->attributes['email'] = strtolower($value);
    }

    /**
     * Définir le temps passé
     */
    public function setTempsPasseAttribute($value)
    {
        $this->attributes['temps_passe'] = (float) $value;
    }

    /**
     * Événements du modèle
     */
    protected static function boot()
    {
        parent::boot();

        // Définir le statut par défaut lors de la création
        static::creating(function ($signalement) {
            if (empty($signalement->statut)) {
                $signalement->statut = 'en_attente';
            }
        });

        // Lorsqu'un signalement est marqué comme résolu
        static::updating(function ($signalement) {
            if ($signalement->isDirty('statut') && $signalement->statut === 'resolu') {
                // S'assurer que la date de résolution est définie
                if (!$signalement->date_resolution) {
                    $signalement->date_resolution = now();
                }
                
                // S'assurer que le rapport est visible par l'admin
                if ($signalement->rapport_observations) {
                    $signalement->rapport_visible_admin = true;
                }
            }
            
            // Si le statut change de résolu à autre chose
            if ($signalement->isDirty('statut') && $signalement->getOriginal('statut') === 'resolu') {
                // Effacer la date de résolution
                $signalement->date_resolution = null;
            }
        });
    }

    /**
     * Méthodes d'instance
     */
    
    /**
     * Ajouter un rapport au signalement
     */
    public function ajouterRapport($tempsPasse, $observations, $fichier = null)
    {
        $this->update([
            'temps_passe' => $tempsPasse,
            'rapport_observations' => $observations,
            'rapport_fichier' => $fichier,
            'date_resolution' => now(),
            'rapport_visible_admin' => true,
            'statut' => 'resolu'
        ]);
        
        return $this;
    }

    /**
     * Ajouter un commentaire à l'historique
     */
    public function ajouterCommentaire($commentaire)
    {
        if ($this->estResolu) {
            throw new \Exception('Impossible d\'ajouter un commentaire à un signalement résolu');
        }
        
        $nouveauCommentaire = now()->format('d/m/Y H:i') . " - " . $commentaire . "\n---\n";
        
        if ($this->commentaire_agent) {
            $this->commentaire_agent = $nouveauCommentaire . $this->commentaire_agent;
        } else {
            $this->commentaire_agent = $nouveauCommentaire;
        }
        
        return $this->save();
    }

    /**
     * Marquer comme résolu avec rapport
     */
    public function marquerResoluAvecRapport($tempsPasse, $observations, $fichier = null)
    {
        if ($this->estResolu) {
            throw new \Exception('Ce signalement est déjà résolu');
        }
        
        return $this->ajouterRapport($tempsPasse, $observations, $fichier);
    }

    /**
     * Obtenir l'historique des commentaires sous forme de tableau
     */
    public function getHistoriqueCommentairesAttribute()
    {
        if (!$this->commentaire_agent) {
            return [];
        }
        
        $commentaires = explode("---\n", $this->commentaire_agent);
        $historique = [];
        
        foreach ($commentaires as $commentaire) {
            $commentaire = trim($commentaire);
            if (!empty($commentaire)) {
                $historique[] = $commentaire;
            }
        }
        
        return $historique;
    }

    /**
     * Vérifier si le fichier de rapport existe
     */
    public function rapportFichierExiste()
    {
        if (!$this->rapport_fichier) {
            return false;
        }
        
        return file_exists(storage_path('app/public/' . $this->rapport_fichier));
    }

    /**
     * Obtenir le nom du fichier de rapport
     */
    public function getNomFichierRapportAttribute()
    {
        if (!$this->rapport_fichier) {
            return null;
        }
        
        return basename($this->rapport_fichier);
    }

    /**
     * Obtenir l'extension du fichier de rapport
     */
    public function getExtensionFichierRapportAttribute()
    {
        if (!$this->rapport_fichier) {
            return null;
        }
        
        return pathinfo($this->rapport_fichier, PATHINFO_EXTENSION);
    }

    /**
     * Obtenir l'icône du fichier de rapport
     */
    public function getIconeFichierRapportAttribute()
    {
        if (!$this->rapport_fichier) {
            return 'fa-file';
        }
        
        $extension = $this->extension_fichier_rapport;
        
        $icones = [
            'pdf' => 'fa-file-pdf',
            'doc' => 'fa-file-word',
            'docx' => 'fa-file-word',
            'jpg' => 'fa-file-image',
            'jpeg' => 'fa-file-image',
            'png' => 'fa-file-image',
            'txt' => 'fa-file-alt',
        ];
        
        return $icones[$extension] ?? 'fa-file';
    }
}