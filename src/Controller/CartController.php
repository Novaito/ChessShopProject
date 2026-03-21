<?php

namespace App\Controller;

use App\Entity\Cart;
use App\Entity\Product;
use App\Entity\User;
use Doctrine\ORM\EntityManager;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/cart', name: 'cart')]
final class CartController extends AbstractController
{
    #[Route('/', name: '')]
    public function cartAction(EntityManagerInterface $em): Response
    {
        $cartRepository = $em->getRepository(Cart::class);
        $userRepository = $em->getRepository(User::class);

        $cartItems = $cartRepository->findBy(['user' => $userRepository->findOneBy(['login' => 'mathieu'])] ); //TODO bon user

        $args = array('items' => $cartItems);

        return $this->render('Cart/Cart.html.twig', $args);
    }

    #[Route('/delete/all', name: '_delete_all')]
    public function deleteAllAction(EntityManagerInterface $em): Response
    {
        $cartRepository = $em->getRepository(Cart::class);
        $userRepository = $em->getRepository(User::class);

        $cartItems = $cartRepository->findBy([ 'user' => $userRepository->findOneBy(['login' => 'mathieu'])]);// TODO bon user

        foreach ($cartItems as $cartItem) {

            $cartItem->getProduct()->setStock($cartItem->getProduct()->getStock() + $cartItem->getAmount());
            $em->remove($cartItem);
        }
        $em->flush();

        return $this->redirect('/cart');

    }

    #[Route('/delete/{id}', name: '_delete')]
    public function deleteAction(int $id, EntityManagerInterface $em): Response
    {
        $cartRepository = $em->getRepository(Cart::class);
        $userRepository = $em->getRepository(User::class);
        $productRepository = $em->getRepository(Product::class);

        $product = $productRepository->find($id);
        $cartItem = $cartRepository->findOneBy(['product'=>$product,
            'user' => $userRepository->findOneBy(['login' => 'mathieu'])]); //TODO bon user
        $product->setStock($product->getStock() + $cartItem->getAmount());

        $em->remove($cartItem);

        $em->flush();

        return $this->redirect("/cart");
    }

    #[Route('/order', name: '_order')]
    public function orderAction(EntityManagerInterface $em): Response
    {
        $cartRepository = $em->getRepository(Cart::class);
        $userRepository = $em->getRepository(User::class);

        $cartItems = $cartRepository->findBy([ 'user' => $userRepository->findOneBy(['login' => 'mathieu'])]);// TODO bon user

        foreach ($cartItems as $cartItem) {
            $em->remove($cartItem);
        }
        $em->flush();

        return $this->redirect('/cart');
    }

}
