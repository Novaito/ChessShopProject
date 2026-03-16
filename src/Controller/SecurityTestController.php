<?php

namespace App\Controller;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/securitytest', name: 'securitytest')]
final class SecurityTestController extends AbstractController
{
    #[Route('/adduser', name: '_adduser')]
    public function index(EntityManagerInterface $em, UserPasswordHasherInterface $passwordHasher): Response
    {
        $user = new User();
        $user
            -> setLogin('tutu_test_user')
            -> setRoles(['ROLE_USER']);
        $hashedPassword = $passwordHasher->hashPassword($user, 'toto_user_test');
        $user->setPassword($hashedPassword);
        $em->persist($user);



        $em->flush();
        return new Response('<body><h1>Success : User added !</h1></body>');

    }

    #[Route('/removeuser', name: '_removeuser')]
    public function removeUser(EntityManagerInterface $em): Response {
        // TEST pour enlever un utilisateur en dur créé
        $user = $em->getRepository(User::class)->find(1);
        $em->remove($user);
        $em->flush();
        return new Response('<body><h1>Success : User deleted !</h1></body>');
    }
}
