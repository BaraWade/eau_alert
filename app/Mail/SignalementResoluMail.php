<?php
// app/Mail/SignalementResoluMail.php

namespace App\Mail;

use App\Models\Signalement;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class SignalementResoluMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public $signalement;
    public $rapport;
    public $agent;

    /**
     * Créer une nouvelle instance de message
     */
    public function __construct(Signalement $signalement, array $rapport, User $agent)
    {
        $this->signalement = $signalement;
        $this->rapport = $rapport;
        $this->agent = $agent;
    }

    /**
     * Construire le message
     */
    public function build()
    {
        return $this->subject('📋 Rapport d\'intervention - Signalement #' . $this->signalement->id . ' résolu')
                    ->markdown('emails.signalement.resolu')
                    ->with([
                        'signalement' => $this->signalement,
                        'rapport' => $this->rapport,
                        'agent' => $this->agent
                    ]);
    }
}