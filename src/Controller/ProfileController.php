<?php

namespace App\Controller;

use App\Entity\User;
use App\Form\ProfileType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\ExpressionLanguage\Expression;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/profile', name: 'profile')]
final class ProfileController extends AbstractController
{
    #[Route('/', name: '')]
    #[IsGranted(new Expression('is_granted(\'ROLE_USER\') or is_granted("ROLE_SUPER_ADMIN")'))]
    public function index(EntityManagerInterface $em, UserPasswordHasherInterface $passwordHasher, Request $request): Response
    {
        $user = $this->getUser();
        $form = $this->createForm(ProfileType::class, $user);
        $form->add('send', SubmitType::class, ['label'=>'Modifier mon compte']);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            if($user->getPassword() == $user->getLogin()){
                $this->addFlash('info', 'Le mot de passe doit être différent du login');
            }else if(strlen($user->getPassword()) < 3 || strlen($user->getPassword()) > 30){
                $this->addFlash('info', 'Le mot de passe doit faire entre 3 et 30 caractères');
            }else{

                $user->setPassword($passwordHasher->hashPassword($user, $form->get('password')->getData()));
                $em->persist($user);
                $em->flush();
                $this->addFlash('info', 'Compte modifié avec succès !');
                if ($this->isSuperAdmin($user)) {
                    return $this->redirectToRoute('home');
                } else {
                    return $this->redirectToRoute('product_list');
                }
            }
        }

        $args = array("form" => $form->createView());
        return $this->render('Profile/profile.html.twig', $args);
    }

    private function isSuperAdmin(User $user): bool {
        foreach ($user->getRoles() as $role) {
            if ($role === 'ROLE_SUPER_ADMIN') {
                return true;
                break;
            }
        }
        return false;
    }
}
