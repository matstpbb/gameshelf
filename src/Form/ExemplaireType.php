<?php

namespace App\Form;

use App\Entity\Exemplaire;
use App\Entity\Jeu;
use App\Enum\EtatExemplaire;
use App\Enum\StatutExemplaire;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\EnumType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ExemplaireType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('jeu', EntityType::class, [
                'label' => 'Jeu',
                'class' => Jeu::class,
                // Un même titre peut exister sur plusieurs plateformes : on affiche les deux.
                'choice_label' => fn (Jeu $jeu) => $jeu->getTitre().' – '.$jeu->getPlateforme(),
                'placeholder' => 'Choisir un jeu',
            ])
            ->add('etat', EnumType::class, [
                'label' => 'État',
                'class' => EtatExemplaire::class,
                'choice_label' => fn (EtatExemplaire $etat) => $etat->getLabel(),
                'placeholder' => 'Choisir un état',
            ])
            ->add('statut', EnumType::class, [
                'label' => 'Statut',
                'class' => StatutExemplaire::class,
                'choice_label' => fn (StatutExemplaire $statut) => $statut->getLabel(),
                'placeholder' => 'Choisir un statut',
            ])
            ->add('prix', NumberType::class, ['label' => 'Prix (en euros)', 'scale' => 2])
            ->add('dateEntree', DateType::class, [
                'label' => 'Date d’arrivée en boutique',
                'input' => 'datetime_immutable',
            ])
            ->add('remarque', TextareaType::class, ['label' => 'Remarque', 'required' => false])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Exemplaire::class,
        ]);
    }
}
