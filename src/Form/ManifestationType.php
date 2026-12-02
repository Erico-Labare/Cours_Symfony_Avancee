<?php

namespace App\Form;

use App\Entity\Manifestation;
use App\Entity\Slogan;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ManifestationType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name', TextType::class, [
                'label' => 'Nom de la manifestation',
            ])
            ->add('description', TextareaType::class, [
                'label' => 'Description',
            ])
            ->add('date', DateTimeType::class, [
                'label' => 'Date de la manifestation',
                'widget' => 'single_text',
                'input' => 'datetime',
            ])
            ->add('slogans', EntityType::class, [
                'class' => Slogan::class,
                'choice_label' => 'content',
                'multiple' => true,
                'expanded' => true,
                'label' => 'Slogans associés',
                'required' => false,
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Manifestation::class,
        ]);
    }
}
