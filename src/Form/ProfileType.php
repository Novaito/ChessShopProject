<?php

namespace App\Form;

use App\Entity\Country;
use App\Entity\User;

use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ProfileType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        /*
         *
        dump($options['data']->getLogin(),
            $options['data']->getPassword(),
            $options['data']->getRoles()[0],
            $options['data']->getLastname(),
            $options['data']->getFirstname());
         */

        $builder
            ->add('login', TextType::class, [
                'attr' => [
                    'value' => $options['data']->getLogin(),
                ]
            ])
            ->add('password', PasswordType::class, [
                'attr' => [
                    'value' => '',
                ]
            ])
            ->add('firstname', TextType::class, [
                'attr' => [
                    'value' => $options['data']->getFirstname(),
                ]
            ])
            ->add('lastname', TextType::class, [
                'attr' => [
                    'value' => $options['data']->getLastname(),
                ]
            ])
            ->add('birthDate')
            ->add('country', EntityType::class, [
                'class' => Country::class,
                'choice_label' => 'name',
            ])
            ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => User::class,
        ]);
    }
}
