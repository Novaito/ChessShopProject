<?php

namespace App\Controller;

use App\Entity\Cart;
use App\Entity\Product;
use App\Entity\User;
use App\Form\ProductListType;
use App\Repository\ProductRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/product', name: 'product')]final class ProductController extends AbstractController
{
    #[Route('/list', name: '_list')]
    public function index(EntityManagerInterface $em, Request $request): Response
    {
        $productRepository = $em->getRepository(Product::class);
        $cartRepository = $em->getRepository(Cart::class);
        $userRepository = $em->getRepository(User::class);

        $products = $productRepository->findAll();
        $productAndFormArray = array();
        foreach ($products as $product) {
            $cartItem = $cartRepository->findOneBy(['product' => $product, 'user' => $userRepository->findOneBy(['login' => 'mathieu'])]); //TODO changer quand il y aura l'authentification

            $start = 0;
            if (!is_null($cartItem)) {
                $start = $cartItem->getAmount() * -1;
            }
            $form_values = array();
            for ($i =$start; $i < $product->getStock(); $i++) {
                $form_values[$i] = $i;
            }

            $form_params = array(
                'data' => ['choices' => $form_values, 'productId' => $product->getId()],
            );

            $form = $this->createForm(ProductListType::class, ["modifStock" => 0], $form_params);
            $form->add('send', SubmitType::class, ['label'=>'modifier']);
            $form->handleRequest($request);

            if($form->isSubmitted() && $form->isValid()) {
                printf("Formulaire envoyé\n");

                $amountSubmitted = $form->get('modifStock')->getData();
                $productSubmittedId = $form->get('productId')->getData();
                if(is_null($productSubmittedId)) {

                printf("ici");
                }
                $productSubmitted = $productRepository->find( $productSubmittedId);

                if(is_null($cartItem)){
                    $newCartItem = new Cart();
                    $newCartItem
                        ->setProduct($productSubmitted)
                        ->setUser($userRepository->findOneBy(['login' => 'mathieu'])) //TODO adapter avec l'user actuel
                        ->setAmount($amountSubmitted);
                    $em->persist($newCartItem);
                }else{
                    $cartItem->setAmount($cartItem->getAmount() + $amountSubmitted);
                    if($cartItem->getAmount() <= 0 ){
                        $em->remove($cartItem);
                    }
                }

                $productSubmitted ->setStock($productSubmitted->getStock() - $amountSubmitted);

                $em->flush();



                return $this->redirect('/product/list');
            }


            array_push($productAndFormArray, ['product'=> $product, 'form' => $form->createView()]);
        }

        $args = array("productsList" => $productAndFormArray);

        return $this->render("Product/List.html.twig", $args);
    }
}
