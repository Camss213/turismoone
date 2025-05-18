<?php

namespace App\Form;

use App\Entity\Voiture;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\MoneyType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Validator\Constraints\File;

class VoitureType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('marque', TextType::class, [
                'label' => 'Marque',
                'attr' => ['class' => 'chrome-input']
            ])
            ->add('modele', TextType::class, [
                'label' => 'Modèle',
                'attr' => ['class' => 'chrome-input']
            ])
            ->add('annee', IntegerType::class, [
                'label' => 'Année',
                'attr' => ['class' => 'chrome-input']
            ])
            ->add('prixParJour', MoneyType::class, [
                'label' => 'Prix par jour (€)',
                'currency' => 'EUR',
                'attr' => ['class' => 'chrome-input']
            ])
            ->add('localisation', TextType::class, [
                'label' => 'Localisation',
                'attr' => ['class' => 'chrome-input']
            ])
            ->add('description', TextareaType::class, [
                'label' => 'Description',
                'attr' => ['class' => 'chrome-input', 'rows' => 5]
            ])
            ->add('disponible', CheckboxType::class, [
                'label' => 'Disponibilité',
                'required' => false,
            ])
            
            ->add('imageFile', FileType::class, [
                'label' => 'Image du véhicule',
                'required' => true,
                'mapped' => true,
                'attr' => ['class' => 'chrome-input'],
                // 🔴 on commente les contraintes
                // 'constraints' => [
                //     new File([
                //         'maxSize' => '2M',
                //         'mimeTypes' => ['image/jpeg', 'image/png', 'image/avif'],
                //         'mimeTypesMessage' => 'Veuillez uploader une image valide (JPG, PNG, AVIF)',
                //     ])
                // ]
            ])
            
            
            ->add('submit', SubmitType::class, [
                'label' => 'Ajouter la voiture',
                'attr' => ['class' => 'voiture-btn']
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Voiture::class,
        ]);
    }
}