<?php

namespace App\DataFixtures;

use App\Entity\Product;
use App\Entity\ProductCountry;
use App\Entity\User;
use App\Entity\Country;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class DataFixtures extends Fixture
{
    private ?UserPasswordHasherInterface $passwordHasher = null;

    public function __construct(UserPasswordHasherInterface $passwordHasher)
    {
        $this->passwordHasher = $passwordHasher;
    }

    public function load(ObjectManager $manager): void
    {
        /*       ==============================
         *      |   >>>>    Products    <<<<  |
         *      ==============================
         */
        $colors = [
            'White',
            'Black',
        ];
        foreach ($colors as $color) {
            $product1 = new Product();
            $product1
                -> setLabel("Rook")
                -> setUnitPrice(9.99)
                -> setStock(100)
                -> setColor($color);
            $manager->persist($product1);

            $product2 = new Product();
            $product2
                -> setLabel("Knight")
                -> setUnitPrice(9.99)
                -> setStock(100)
                -> setColor($color);
            $manager->persist($product2);
            $product3 = new Product();
            $product3
                -> setLabel("Bishop")
                -> setUnitPrice(9.99)
                -> setStock(100)
                -> setColor($color);
            $manager->persist($product3);
            $product4 = new Product();
            $product4
                -> setLabel("Queen")
                -> setUnitPrice(16.99)
                -> setStock(50)
                -> setColor($color);
            $manager->persist($product4);
            $product5 = new Product();
            $product5
                -> setLabel("King")
                -> setUnitPrice(16.99)
                -> setStock(50)
                -> setColor($color);
            $manager->persist($product5);
            $product6 = new Product();
            $product6
                -> setLabel("Pawn")
                -> setUnitPrice(6.99)
                -> setStock(400)
                -> setColor($color);
            $manager->persist($product6);
        }


        /*       ===============================
         *      |   >>>>    Countries    <<<<  |
         *      ===============================
         */
        $country1 = new Country();
        $country1
            ->setName('France')
            ->setCode('fr');
        $manager->persist($country1);

        $country2 = new Country();
        $country2
            ->setName('Germany')
            ->setCode('de');
        $manager->persist($country2);

        $country3 = new Country();
        $country3
            ->setName('England')
            ->setCode('en');
        $manager->persist($country3);

        /*       =====================================
         *      |   >>>>    ProductCountry    <<<<   |
         *      ======================================
         */
        $productCountry1 = new ProductCountry();
        $productCountry1
            ->setCountry($country1)
            ->setProduct($product1);
        $productCountry2 = new ProductCountry();
        $productCountry2
            ->setCountry($country2)
            ->setProduct($product1);
        $productCountry3 = new ProductCountry();
        $productCountry3
            ->setCountry($country2)
            ->setProduct($product3);

        $manager->persist($productCountry1);
        $manager->persist($productCountry2);
        $manager->persist($productCountry3);


        /*       ============================
         *      |   >>>>    Users    <<<<   |
         *      ============================
         */
        $user1 = new User();
        $user1
            -> setLogin('sadmin')
            -> setRoles(['ROLE_SUPER_ADMIN'])
            -> setFirstname('Master')
            -> setLastname('Granted')
            -> setBirthDate(new \DateTime("05/22/1990"))
            -> setCountry($country2);
        $hashedPassword = $this->passwordHasher->hashPassword($user1, 'nimdas');
        $user1->setPassword($hashedPassword);
        $manager->persist($user1);

        $user2 = new User();
        $user2
            -> setLogin('gilles')
            -> setRoles(['ROLE_ADMIN'])
            -> setFirstName('Gilles')
            -> setLastName('Subrenat')
            -> setBirthDate(new \DateTime("09/12/1986"))
            -> setCountry($country1);
        $hashedPassword = $this->passwordHasher->hashPassword($user2, 'sellig');
        $user2->setPassword($hashedPassword);
        $manager->persist($user2);

        $user3 = new User();
        $user3
            -> setLogin('rita')
            -> setRoles(['ROLE_USER'])
            -> setFirstName('Rita')
            -> setLastName('Zrour')
            -> setBirthDate(new \DateTime("02/29/1991"))
            -> setCountry($country3);
        $hashedPassword = $this->passwordHasher->hashPassword($user3, 'atir');
        $user3->setPassword($hashedPassword);
        $manager->persist($user3);

        $user4 = new User();
        $user4
            -> setLogin('mathieu')
            -> setRoles(['ROLE_USER'])
            -> setFirstName('Mathieu')
            -> setLastName('Chartier')
            -> setBirthDate(new \DateTime("10/02/1995"))
            -> setCountry($country1);
        $hashedPassword = $this->passwordHasher->hashPassword($user4, 'ueihtam');
        $user4->setPassword($hashedPassword);
        $manager->persist($user4);

        $manager->flush();
    }
}
