<?php

namespace App\Controller;

use App\Entity\User;
use App\Form\AddAdminType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/admin', name: 'admin')]
final class AdminController extends AbstractController
{
    #[Route('/add', name: '_add')]
    public function addAction(EntityManagerInterface $em, Request $request): Response
    {
        $usersRepository = $em->getRepository(User::class);

        $simpleUsers = $usersRepository->createQueryBuilder('user')
            ->where('user.roles LIKE :roles')
            ->setParameter('roles', '%"ROLE_USER"%')
            ->getQuery()
            ->getResult();

        $options['data']['users'] = array();
        foreach ($simpleUsers as $user) {
            $options['data']['users'][$user->getLogin()] = $user->getId();
        }

        $form = $this->createForm(AddAdminType::class, null, $options);
        $form->add('send', SubmitType::class, ['label'=>'Ajouter']);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $userId = $form->get('userId')->getData();
            $user = $usersRepository->find($userId);
            $user->setRoles(['ROLE_ADMIN']);

            $em->flush();

            return $this->redirectToRoute('admin_add');

        }

        $args = array('form' => $form->createView());

        return $this->render('Admin/Add.html.twig', $args);
    }
}
