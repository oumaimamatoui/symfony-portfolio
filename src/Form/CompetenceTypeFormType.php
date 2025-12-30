<?php

// src/Form/CompetenceType.php
namespace App\Form;

use App\Entity\Competence;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class CompetenceType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name', TextType::class, [
                'label' => 'Nom de la compétence',
                'attr' => ['placeholder' => 'Ex: PHP, Symfony, React']
            ])
            ->add('experience', TextType::class, [
                'label' => 'Années d\'expérience / Niveau',
                'attr' => ['placeholder' => 'Ex: 5 ans, Expert'],
                'required' => false,
            ])
            ->add('icon', TextType::class, [ // New field
                'label' => 'Icône Font Awesome (ex: fa-php)',
                'attr' => ['placeholder' => 'Ex: fas fa-code, fab fa-symfony'],
                'required' => false,
                'help' => 'Recherchez une icône sur Font Awesome et copiez la classe complète (ex: "fas fa-code" ou "fab fa-php").',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Competence::class,
        ]);
    }
}