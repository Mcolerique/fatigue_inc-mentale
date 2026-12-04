<?php

namespace App\Notifications;

use App\Models\Myuser;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

/**
 * Rappel envoyé avant la fermeture définitive d'un compte,
 * au titulaire du compte et aux administrateurs.
 * Les utilisateurs n'ont pas d'email : le rappel est affiché dans "Mon compte".
 */
class RappelFermetureCompte extends Notification
{
    use Queueable;

    public function __construct(public Myuser $compte) {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * @return array{identifiant: string, date_fermeture: string, message: string}
     */
    public function toArray(object $notifiable): array
    {
        $date = $this->compte->date_fermeture->format('d/m/Y');
        $isOwner = $notifiable instanceof Myuser && $notifiable->is($this->compte);

        return [
            'identifiant' => $this->compte->identifiant,
            'date_fermeture' => $this->compte->date_fermeture->toIso8601String(),
            'message' => $isOwner
                ? "Rappel : votre compte sera définitivement fermé le {$date}. Vous pouvez encore annuler la fermeture."
                : "Rappel : le compte de {$this->compte->identifiant} sera définitivement fermé le {$date}.",
        ];
    }
}
