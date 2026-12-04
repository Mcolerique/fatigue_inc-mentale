<?php

namespace App\Console\Commands;

use App\Models\Myuser;
use App\Notifications\RappelFermetureCompte;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Notification;

/**
 * Lancée chaque jour par le planificateur (routes/console.php) :
 * 1. ferme définitivement les comptes arrivés à échéance dont le rappel a déjà été envoyé ;
 * 2. envoie le rappel aux comptes proches de l'échéance (et aux administrateurs).
 * Un compte n'est donc jamais fermé sans avoir reçu de rappel au moins un jour avant.
 */
#[Signature('comptes:fermer')]
#[Description('Envoie les rappels de fermeture et ferme les comptes arrivés à échéance')]
class FermerComptes extends Command
{
    public function handle(): int
    {
        $now = Carbon::now();

        $dueAccounts = Myuser::closureScheduled()
            ->where('date_fermeture', '<=', $now)
            ->whereNotNull('rappel_fermeture_envoye_le')
            ->get();

        foreach ($dueAccounts as $account) {
            $account->closeDefinitively();
            $this->info("Compte {$account->identifiant} fermé définitivement.");
        }

        $accountsToRemind = Myuser::closureScheduled()
            ->whereNull('rappel_fermeture_envoye_le')
            ->where('date_fermeture', '<=', $now->copy()->addDays(Myuser::JOURS_RAPPEL_AVANT_FERMETURE))
            ->get();

        $admins = Myuser::where('role', 'admin')->get();

        foreach ($accountsToRemind as $account) {
            $account->notify(new RappelFermetureCompte($account));
            Notification::send($admins->reject->is($account), new RappelFermetureCompte($account));

            $account->forceFill(['rappel_fermeture_envoye_le' => $now])->save();
            $this->info("Rappel de fermeture envoyé pour {$account->identifiant}.");
        }

        return self::SUCCESS;
    }
}
