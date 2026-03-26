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
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/cart', name: 'cart')]
final class CartController extends AbstractController
{
    #[Route('/', name: '')]
    #[IsGranted('ROLE_USER')]
    public function cartAction(EntityManagerInterface $em): Response
    {
        $cartRepository = $em->getRepository(Cart::class);
        $price = 0;

        $cartItems = $cartRepository->findBy(['user' => $this->getUser()] );

        foreach ($cartItems as $cartItem) {
            $price = $price + ($cartItem->getProduct()->getUnitPrice() * $cartItem->getAmount());
        }

        $args = array('items' => $cartItems, 'price' => $price);

        return $this->render('Cart/Cart.html.twig', $args);
    }

    #[Route('/delete/all', name: '_delete_all')]
    #[IsGranted('ROLE_USER')]
    public function deleteAllAction(EntityManagerInterface $em): Response
    {
        $cartRepository = $em->getRepository(Cart::class);

        $cartItems = $cartRepository->findBy([ 'user' => $this->getUser()]);

        foreach ($cartItems as $cartItem) {

            $cartItem->getProduct()->setStock($cartItem->getProduct()->getStock() + $cartItem->getAmount());
            $em->remove($cartItem);
        }
        $em->flush();

        return $this->redirect('/cart');

    }

    #[Route('/delete/{id}', name: '_delete')]
    #[IsGranted('ROLE_USER')]
    public function deleteAction(int $id, EntityManagerInterface $em): Response
    {
        $cartRepository = $em->getRepository(Cart::class);
        $userRepository = $em->getRepository(User::class);
        $productRepository = $em->getRepository(Product::class);

        $product = $productRepository->find($id);
        $cartItem = $cartRepository->findOneBy(['product'=>$product,
            'user' => $this->getUser()]);
        $product->setStock($product->getStock() + $cartItem->getAmount());

        $em->remove($cartItem);

        $em->flush();

        return $this->redirect("/cart");
    }

    #[Route('/order', name: '_order')]
    #[IsGranted('ROLE_USER')]
    public function orderAction(EntityManagerInterface $em): Response
    {
        $cartRepository = $em->getRepository(Cart::class);

        $cartItems = $cartRepository->findBy([ 'user' => $this->getUser()]);

        foreach ($cartItems as $cartItem) {
            $em->remove($cartItem);
        }
        $em->flush();

        return $this->redirect('/cart');
    }

    #[Route('/nbitems', name: '_nbitems')]
    #[IsGranted('ROLE_USER')]
    public function nbItemsAction(EntityManagerInterface $em): Response
    {
        $cartRepository = $em->getRepository(Cart::class);
        $cartItems = $cartRepository->findBy([ 'user' => $this->getUser()]);
        $nbItems = 0;
        foreach ($cartItems as $cartItem) {
            $nbItems = $nbItems + $cartItem->getAmount();
        }
        $args = array('nbItems' => $nbItems);
        return $this->render('Cart/_cart_item_number.html.twig', $args);
    }

}
