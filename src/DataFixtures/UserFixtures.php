<?php

namespace App\DataFixtures;

use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class UserFixtures extends Fixture
{
    private ?UserPasswordHasherInterface $passwordHasher = null;

    public function __construct(UserPasswordHasherInterface $passwordHasher)
    {
        $this->passwordHasher = $passwordHasher;
    }

    public function load(ObjectManager $manager): void
    {

        /*      +===========================+
         *      |   >>>>    Users    <<<<   |
         *      +===========================+
         */
        $product1 = new User();
        $product1
            -> setLogin('sadmin')
            -> setRoles(['ROLE_SUPER_ADMIN']);
        $hashedPassword = $this->passwordHasher->hashPassword($product1, 'nimdas');
        $product1->setPassword($hashedPassword);
        $manager->persist($product1);

        $product2 = new User();
        $product2
            -> setLogin('gilles')
            -> setRoles(['ROLE_ADMIN']);
        $hashedPassword = $this->passwordHasher->hashPassword($product2, 'sellig');
        $product2->setPassword($hashedPassword);
        $manager->persist($product2);

        $product3 = new User();
        $product3
            -> setLogin('rita')
            -> setRoles(['ROLE_USER']);
        $hashedPassword = $this->passwordHasher->hashPassword($product3, 'atir');
        $product3->setPassword($hashedPassword);
        $manager->persist($product3);

        $product4 = new User();
        $product4
            -> setLogin('mathieu')
            -> setRoles(['ROLE_USER']);
        $hashedPassword = $this->passwordHasher->hashPassword($product4, 'ueihtam');
        $product4->setPassword($hashedPassword);
        $manager->persist($product4);



        $manager->flush();
    }
}
