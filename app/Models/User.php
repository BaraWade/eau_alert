<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     * SEULEMENT les champs qui existent dans votre table 'users'
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'status',
        'email_verified_at',
        'remember_token',
        // N'INCLUEZ PAS 'telephone' et 'ville' car ils n'existent pas dans votre table
    ];

    /**
     * The attributes that should be hidden for serialization.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    /**
     * Relation avec les signalements assignés à cet agent
     */
    public function signalementsAssignes()
    {
        return $this->hasMany(Signalement::class, 'agent_id');
    }

    /**
     * Scope pour les utilisateurs avec le rôle agent
     */
    public function scopeAgents($query)
    {
        return $query->where('role', 'agent');
    }

    /**
     * Scope pour les agents actifs
     */
    public function scopeActifs($query)
    {
        return $query->where('status', 'actif');
    }

    /**
     * Scope pour les utilisateurs en attente
     */
    public function scopeEnAttente($query)
    {
        return $query->where('status', 'en_attente');
    }

    /**
     * Vérifier si l'utilisateur est un agent
     */
    public function getEstAgentAttribute()
    {
        return $this->role === 'agent';
    }

    /**
     * Vérifier si l'utilisateur est un admin
     */
    public function getEstAdminAttribute()
    {
        return $this->role === 'admin';
    }

    /**
     * Vérifier si l'utilisateur est un super admin
     */
    public function getEstSuperAdminAttribute()
    {
        return $this->role === 'super_admin';
    }

    /**
     * Vérifier si l'utilisateur est actif
     */
    public function getEstActifAttribute()
    {
        return $this->status === 'actif';
    }

    /**
     * Vérifier si l'utilisateur est en attente
     */
    public function getEstEnAttenteAttribute()
    {
        return $this->status === 'en_attente';
    }

    /**
     * Obtenir le nombre de signalements assignés
     */
    public function getNombreSignalementsAttribute()
    {
        return $this->signalementsAssignes()->count();
    }

    /**
     * Obtenir le nombre de signalements en cours
     */
    public function getNombreSignalementsEnCoursAttribute()
    {
        return $this->signalementsAssignes()->where('statut', 'en_cours')->count();
    }

    /**
     * Obtenir le nombre de signalements traités
     */
    public function getNombreSignalementsTraitesAttribute()
    {
        return $this->signalementsAssignes()->where('statut', 'traité')->count();
    }

    /**
     * Méthodes de vérification de statut (pour les middlewares)
     */
    public function isAgent()
    {
        return $this->role === 'agent';
    }

    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isSuperAdmin()
    {
        return $this->role === 'super_admin';
    }

    public function isActive()
    {
        return $this->status === 'actif';
    }

    public function isPending()
    {
        return $this->status === 'en_attente';
    }

    /**
     * Méthode pour valider un agent
     */
    public function valider()
    {
        $this->status = 'actif';
        $this->save();
        return $this;
    }

    /**
     * Méthode pour rejeter un agent
     */
    public function rejeter()
    {
        $this->status = 'rejeté';
        $this->save();
        return $this;
    }
}