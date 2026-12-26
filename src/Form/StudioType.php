<?php

namespace App\Form;

use App\Entity\Studio;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class StudioType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        // input datetime_immutable : l'entité attend des objets DateTimeImmutable.
        $builder
            ->add('nom', TextType::class, ['label' => 'Nom'])
            ->add('dateFondation', DateType::class, [
                'label' => 'Date de fondation',
                'input' => 'datetime_immutable',
            ])
            ->add('dateFermeture', DateType::class, [
                'label' => 'Date de fermeture',
                'input' => 'datetime_immutable',
                'required' => false,
            ])
            ->add('pays', TextType::class, ['label' => 'Pays', 'required' => false])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Studio::class,
        ]);
    }
}
