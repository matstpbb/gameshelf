<?php

namespace App\Form;

use App\Entity\Editeur;
use App\Entity\Jeu;
use App\Entity\Studio;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\UrlType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class JeuType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('titre', TextType::class, ['label' => 'Titre'])
            ->add('plateforme', TextType::class, ['label' => 'Plateforme'])
            ->add('ean', TextType::class, ['label' => 'Code EAN (13 chiffres)'])
            ->add('jaquette', UrlType::class, [
                'label' => 'Adresse de la jaquette',
                'default_protocol' => null,
            ])
            ->add('dateSortie', DateType::class, [
                'label' => 'Date de sortie',
                'input' => 'datetime_immutable',
            ])
            ->add('resume', TextareaType::class, ['label' => 'Résumé'])
            ->add('dureeVie', IntegerType::class, [
                'label' => 'Durée de vie (en heures)',
                'required' => false,
            ])
            ->add('editeur', EntityType::class, [
                'label' => 'Éditeur',
                'class' => Editeur::class,
                'choice_label' => 'nom', // propriété affichée dans la liste
                'placeholder' => 'Choisir un éditeur',
            ])
            ->add('studios', EntityType::class, [
                'label' => 'Studios',
                'class' => Studio::class,
                'choice_label' => 'nom',
                'multiple' => true,
                'required' => false,
                'help' => 'Ctrl + clic pour choisir plusieurs studios',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Jeu::class,
        ]);
    }
}
