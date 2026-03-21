<?php

namespace App\Form;

use App\Entity\Product;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ProductType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('label',
            TextType::class,
            [
                'label' => 'Nom du produit',
                'attr' => ['placeholder' => 'Nom'],
            ])
            ->add('unitPrice',
            NumberType::class,
            [
                'label' => 'Prix unitaire'
             ])
            ->add('stock',
            IntegerType::class,
            [
                'label' => 'Nombre en stock',
            ])
            ->add('color',
            ChoiceType::class,
            [
                'choices' => [
                    "noir"=>"noir",
                    "blanc"=>"blanc",
                    ]
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Product::class,
        ]);
    }
}
