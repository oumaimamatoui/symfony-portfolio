<?php
// src/Form/ContactFormType.php
namespace App\Form;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Constraints\Email as EmailConstraint;
use Symfony\Component\Validator\Constraints\Length;

class ContactFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name', TextType::class, [
                'label' => $options['show_labels'] ? 'Votre Nom' : false,
                'attr' => ['placeholder' => 'Votre Nom Complet'],
                'constraints' => [
                    new NotBlank(['message' => 'Veuillez entrer votre nom.']),
                    new Length(['min' => 2, 'max' => 100, 'minMessage' => 'Votre nom doit contenir au moins {{ limit }} caractères.', 'maxMessage' => 'Votre nom ne peut pas dépasser {{ limit }} caractères.'])
                ],
            ])
            ->add('email', EmailType::class, [
                'label' => $options['show_labels'] ? 'Votre Email' : false,
                'attr' => ['placeholder' => 'exemple@domaine.com'],
                'constraints' => [
                    new NotBlank(['message' => 'Veuillez entrer votre email.']),
                    new EmailConstraint(['message' => 'L\'adresse email "{{ value }}" n\'est pas valide.']),
                ],
            ])
            ->add('subject', TextType::class, [
                'label' => $options['show_labels'] ? 'Sujet du message' : false,
                'attr' => ['placeholder' => 'Objet de votre demande'],
                'constraints' => [
                    new NotBlank(['message' => 'Veuillez entrer un sujet.']),
                    new Length(['min' => 3, 'max' => 150, 'minMessage' => 'Le sujet doit contenir au moins {{ limit }} caractères.', 'maxMessage' => 'Le sujet ne peut pas dépasser {{ limit }} caractères.'])
                ],
            ])
            ->add('message', TextareaType::class, [
                'label' => $options['show_labels'] ? 'Votre Message' : false,
                'attr' => ['rows' => 5, 'placeholder' => 'Écrivez votre message ici...'],
                'constraints' => [
                    new NotBlank(['message' => 'Veuillez écrire votre message.']),
                    new Length(['min' => 10, 'minMessage' => 'Votre message doit contenir au moins {{ limit }} caractères.'])
                ],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'show_labels' => true,
            // No data_class as it's not bound to an entity
        ]);

        $resolver->setAllowedTypes('show_labels', 'bool');
    }
}