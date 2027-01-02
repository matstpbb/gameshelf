<?php

namespace App\Security\Voter;

use App\Entity\Jeu;
use App\Entity\User;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\Voter\Vote;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;

final class JeuVoter extends Voter
{
    public const IS_CREATOR = 'jeu.is_creator';

    // Ce Voter est-il concerné ? Seulement pour la question « jeu.is_creator », posée sur un jeu.
    protected function supports(string $attribute, mixed $subject): bool
    {
        return self::IS_CREATOR === $attribute && $subject instanceof Jeu;
    }

    // La réponse : oui si l'utilisateur connecté est le créateur du jeu.
    protected function voteOnAttribute(string $attribute, mixed $subject, TokenInterface $token, ?Vote $vote = null): bool
    {
        $user = $token->getUser();

        // Un visiteur non connecté n'est le créateur de rien.
        if (!$user instanceof User) {
            $vote?->addReason('L’utilisateur n’est pas connecté.');

            return false;
        }

        return $subject->getCreatedBy() === $user;
    }
}
