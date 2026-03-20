<?php

namespace App\Form;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\HiddenType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ProductListType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {

        $choices = $options['data']['choices'];
        $productId = $options['data']['productId'];

        $builder
            ->add('modifStock',
            ChoiceType::class,
            [
                'choices' => [$choices],
                'expanded' => false,
                'data' => 0

            ])
            ->add('formConcerned',
            HiddenType::class,
            [
                'data' => $productId,
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            // Configure your form options here
        ]);
    }
}
