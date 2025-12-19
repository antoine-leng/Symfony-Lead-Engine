<?php

namespace App\Form;

use App\Entity\Specialty;
use App\Entity\User;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\TelType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\IsTrue;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\NotBlank;

class RegistrationFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('userType', ChoiceType::class, [
                'label' => 'Type de compte',
                'mapped' => false,
                'choices' => [
                    'Particulier - Je cherche des professionnels' => 'client',
                    'Professionnel - Je propose mes services' => 'pro',
                ],
                'expanded' => true,
                'data' => 'client',
                'attr' => ['class' => 'user-type-radio'],
            ])
            ->add('name', TextType::class, [
                'label' => 'Nom complet',
                'attr' => ['class' => 'form-control'],
            ])
            ->add('email', EmailType::class, [
                'label' => 'Email',
                'attr' => ['class' => 'form-control'],
            ])
            ->add('phone', TelType::class, [
                'label' => 'Téléphone',
                'required' => false,
                'attr' => ['class' => 'form-control'],
            ])
            ->add('plainPassword', PasswordType::class, [
                'label' => 'Mot de passe',
                'mapped' => false,
                'attr' => ['class' => 'form-control'],
                'constraints' => [
                    new NotBlank(message: 'Veuillez saisir un mot de passe'),
                    new Length(
                        min: 6,
                        minMessage: 'Le mot de passe doit contenir au moins {{ limit }} caractères',
                        max: 4096
                    ),
                ],
            ])
            // Champs professionnels
            ->add('companyName', TextType::class, [
                'label' => 'Nom de l\'entreprise',
                'mapped' => false,
                'required' => false,
                'attr' => ['class' => 'form-control pro-field'],
            ])
            ->add('siret', TextType::class, [
                'label' => 'SIRET (optionnel)',
                'mapped' => false,
                'required' => false,
                'attr' => ['class' => 'form-control pro-field', 'maxlength' => 14],
            ])
            ->add('description', TextareaType::class, [
                'label' => 'Description de votre activité',
                'mapped' => false,
                'required' => false,
                'attr' => ['class' => 'form-control pro-field', 'rows' => 4],
            ])
            ->add('specialties', EntityType::class, [
                'label' => 'Spécialités',
                'class' => Specialty::class,
                'choice_label' => 'name',
                'mapped' => false,
                'required' => false,
                'multiple' => true,
                'expanded' => true,
                'attr' => ['class' => 'pro-field'],
            ])
            ->add('address', TextType::class, [
                'label' => 'Adresse',
                'mapped' => false,
                'required' => false,
                'attr' => ['class' => 'form-control pro-field'],
            ])
            ->add('zipCode', TextType::class, [
                'label' => 'Code postal',
                'mapped' => false,
                'required' => false,
                'attr' => ['class' => 'form-control pro-field'],
            ])
            ->add('city', TextType::class, [
                'label' => 'Ville',
                'mapped' => false,
                'required' => false,
                'attr' => ['class' => 'form-control pro-field'],
            ])
            ->add('serviceZipCodes', TextType::class, [
                'label' => 'Zones d\'intervention (codes postaux séparés par des virgules)',
                'mapped' => false,
                'required' => false,
                'attr' => [
                    'class' => 'form-control pro-field',
                    'placeholder' => 'Ex: 75001, 75002, 75003'
                ],
            ])
            ->add('agreeTerms', CheckboxType::class, [
                'label' => 'J\'accepte les conditions d\'utilisation',
                'mapped' => false,
                'constraints' => [
                    new IsTrue(message: 'Vous devez accepter les conditions.'),
                ],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => User::class,
        ]);
    }
}
