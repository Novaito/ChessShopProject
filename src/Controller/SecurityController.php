<?php

namespace App\Controller;

use App\Entity\User;
use App\Form\AccountCreationType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;

#[Route(path:'/security', name: 'security')]
class SecurityController extends AbstractController
{
    #[Route(path: '/login', name: '_login')]
    public function loginAction(AuthenticationUtils $authenticationUtils): Response
    {
        // get the login error if there is one
        $error = $authenticationUtils->getLastAuthenticationError();

        // last username entered by the user
        $lastUsername = $authenticationUtils->getLastUsername();

        return $this->render('security/login.html.twig', [
            'last_username' => $lastUsername,
            'error' => $error,
        ]);
    }

    #[Route(path: '/logout', name: '_logout')]
    public function logoutAction(): void
    {
        throw new \LogicException('This method can be blank - it will be intercepted by the logout key on your firewall.');
    }

    #[Route(path: '/create_account', name: '_create_account')]
    public function createAccountAction(EntityManagerInterface $em, UserPasswordHasherInterface $passwordHasher, Request $request): Response {
        $user = new User();
        $form = $this->createForm(AccountCreationType::class, $user);
        $form->add('send', SubmitType::class, ['label'=>'Créer mon compte']);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $user->setRoles(['ROLE_USER']);
            $user->setPassword($passwordHasher->hashPassword($user, $user->getPassword()));
            $em->persist($user);
            $em->flush();
            $this->addFlash('info', 'Compte créé avec succès');
            return $this->redirectToRoute('home');
        }

        if ($form->isSubmitted()) {
            $this->addFlash('info', 'Champs incorrects ou manquant');
        }

        $args = array("form" => $form->createView());
        return $this->render('security/create_account.html.twig', $args);
    }
}
