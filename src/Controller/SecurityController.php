<?php

namespace App\Controller;

use App\Entity\Cart;
use App\Entity\User;
use App\Form\AccountCreationType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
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

        return $this->render('Security/login.html.twig', [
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

            if($user->getPassword() == $user->getLogin()){
                $this->addFlash('info', 'Le mot de passe doit être différent du login');
            }else if(strlen($user->getPassword()) < 3 || strlen($user->getPassword()) > 30){
                $this->addFlash('info', 'Le mot de passe doit faire entre 3 et 30 caractères');
            }else{
                $user->setRoles(['ROLE_USER']);
                $user->setPassword($passwordHasher->hashPassword($user, $user->getPassword()));
                $em->persist($user);
                $em->flush();
                $this->addFlash('info', 'Compte créé avec succès');
                return $this->redirectToRoute('home');
            }

        }

        if ($form->isSubmitted()) {
            $this->addFlash('info', 'Champs incorrects ou manquant');
        }

        $args = array("form" => $form->createView());
        return $this->render('Security/create_account.html.twig', $args);
    }

    #[Route(path: '/delete/user/{id}', name: '_delete_user')]
    #[IsGranted('ROLE_ADMIN')]
    public function deleteAccountAction(int $id, EntityManagerInterface $em, Request $request): Response {

        $userRepository = $em->getRepository(User::class);
        $user = $userRepository->find($id);

        if($user == $this->getUser() ||  in_array('ROLE_SUPER_ADMIN', $user->getRoles())){
            $this->addFlash('info', 'Impossible de suppprimer cet utilisateur');
            return $this->redirectToRoute('home');
        }

        $cartRepository = $em->getRepository(Cart::class);
        $userRepository = $em->getRepository(User::class);

        $cartItems = $cartRepository->findBy([ 'user' => $userRepository->find($id)]);

        foreach ($cartItems as $cartItem) {

            $cartItem->getProduct()->setStock($cartItem->getProduct()->getStock() + $cartItem->getAmount());
            $em->remove($cartItem);
        }

        $em->remove($user);
        $em->flush();

        return $this->redirectToRoute("admin_manage_users");

    }

}
