<?php

namespace App;

/**
 * Statut d'acceptation d'un compte utilisateur (colonne myusers.statut).
 */
enum StatutCompte: string
{
    case Attente = 'attente';
    case Valide = 'valide';
    case Pause = 'pause';
    case Refuse = 'refuse';
    case Suppression = 'suppression';

    /**
     * Libellé court affiché à l'utilisateur.
     */
    public function label(): string
    {
        return match ($this) {
            self::Attente => 'En attente de validation',
            self::Valide => 'Validé',
            self::Pause => 'En pause',
            self::Refuse => 'Refusé',
            self::Suppression => 'En cours de suppression',
        };
    }

    /**
     * Explication affichée sous le statut dans "Mon compte".
     */
    public function description(): string
    {
        return match ($this) {
            self::Attente => 'Un administrateur doit valider votre compte avant que vos inventions puissent apparaître sur la frise.',
            self::Valide => 'Votre compte est validé : vos inventions pourront apparaître sur la frise après validation par un administrateur.',
            self::Pause => 'Votre compte a été mis en pause par un administrateur.',
            self::Refuse => 'Votre demande de compte a été refusée par un administrateur.',
            self::Suppression => 'La fermeture de votre compte est programmée : il reste utilisable jusqu\'à l\'échéance.',
        };
    }

    /**
     * Classes Tailwind du badge de statut.
     */
    public function badgeClasses(): string
    {
        return match ($this) {
            self::Attente => 'bg-amber-500 text-black',
            self::Valide => 'bg-green-600 text-white',
            self::Pause => 'bg-slate-500 text-white',
            self::Refuse, self::Suppression => 'bg-red-600 text-white',
        };
    }
}
