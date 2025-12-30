<?php

namespace App\Form;

use App\Entity\Experience; // Ensure this is the correct path to your Experience entity
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ExperienceType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('title', TextType::class, [
                'label' => 'Titre du poste',
                'attr' => ['placeholder' => 'Ex: Développeur Web Full Stack'],
                // 'required' => true, // HTML5 required; server-side validation on entity is more robust
            ])
            ->add('company', TextType::class, [
                'label' => 'Entreprise',
                'attr' => ['placeholder' => 'Ex: Nom de l\'entreprise'],
                // 'required' => true,
            ])
            ->add('startdate', DateType::class, [
                'label' => 'Date de début',
                'widget' => 'single_text', // Renders as <input type="date">
                'html5' => true,
                'input' => 'datetime', // To ensure it works with mutable DateTime objects in the entity
                'model_timezone' => 'UTC', // Or your application's timezone
                'view_timezone' => 'UTC',  // Or your application's timezone
                // 'required' => true, // If startdate is always required by business logic
            ])
            ->add('endate', DateType::class, [
                'label' => 'Date de fin (laisser vide si poste actuel)',
                'widget' => 'single_text',
                'html5' => true,
                'input' => 'datetime', // To ensure it works with mutable DateTime objects in the entity
                'required' => false,   // End date is often optional
                'model_timezone' => 'UTC',
                'view_timezone' => 'UTC',
            ])
            ->add('description', TextareaType::class, [
                'label' => 'Description des missions',
                'attr' => [
                    'rows' => 5,
                    'placeholder' => 'Décrivez vos responsabilités et réalisations...'
                ],
                'required' => false, // Description is optional
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Experience::class, // Bind this form to the Experience entity
        ]);
    }
}