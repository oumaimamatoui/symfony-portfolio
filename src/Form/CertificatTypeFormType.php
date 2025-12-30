<?php

namespace App\Form;

use App\Entity\Certificat;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class CertificatType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('titre', TextType::class, [ /* ... */ ])
            ->add('dateObtention', DateType::class, [
                'label' => 'Date d\'obtention',
                'widget' => 'single_text',
                'html5' => true,
                'input'  => 'datetime_immutable', // <<< CRITICAL LINE
                'required' => false,
                // 'model_timezone' => 'UTC', // Optional but good
                // 'view_timezone' => 'UTC',  // Optional but good
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Certificat::class,
        ]);
    }
}