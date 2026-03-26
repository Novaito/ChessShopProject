<?php

namespace App\Controller;

use App\Entity\Cart;
use App\Entity\Product;
use App\Form\ProductListType;
use App\Form\ProductType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/product', name: 'product')]final class ProductController extends AbstractController
{
    #[Route('/list', name: '_list')]
    #[IsGranted('ROLE_USER')]
    public function listAction(EntityManagerInterface $em, Request $request): Response
    {
        $productRepository = $em->getRepository(Product::class);
        $cartRepository = $em->getRepository(Cart::class);


        $query =
            $em->createQuery("
            SELECT p, c.amount 
            FROM App\Entity\Product p 
            LEFT JOIN App\Entity\Cart c WITH p = c.product AND c.user = :user")
            //WHERE c.user = :user OR c.user IS NULL")
        ->setParameter('user', $this->getUser());
        $queryRes = $query->getResult();
        $productAndFormArray = array();
        foreach ($queryRes as $line) {
            //$cartItem = $cartRepository->findOneBy(['product' => $product, 'user' => $this->getUser()]);
            $product = $line[0];
            $amountInCarts = $line['amount'];
            $start = 0;
            if (!is_null($amountInCarts)) {
                $start = $amountInCarts * -1;
            }
            $form_values = array();
            for ($i =$start; $i <= $product->getStock(); $i++) {
                $form_values[$i] = $i;
            }

            $form_params = array(
                'data' => ['choices' => $form_values, 'productId' => $product->getId()],
            );

            $form = $this->createForm(ProductListType::class, ["modifStock" => 0], $form_params);
            $form->add('send', SubmitType::class, ['label'=>'modifier']);
            $form->handleRequest($request);

            if($form->isSubmitted() && $form->isValid()) {
                $amountSubmitted = $form->get('modifStock')->getData();
                $productSubmittedId = $form->get('productId')->getData();
                if(is_null($productSubmittedId)) {

                }
                $productSubmitted = $productRepository->find( $productSubmittedId);

                $submittedCartItem = $cartRepository->findOneBy(['product' => $productSubmitted, 'user' => $this->getUser()]);

                if(is_null($submittedCartItem)){
                    $submittedCartItem = new Cart();
                    $submittedCartItem
                        ->setProduct($productSubmitted)
                        ->setUser($this->getUser())
                        ->setAmount($amountSubmitted);
                    $em->persist($submittedCartItem);
                }else{
                    $submittedCartItem->setAmount($submittedCartItem->getAmount() + $amountSubmitted);
                    if($submittedCartItem->getAmount() <= 0 ){
                        $em->remove($submittedCartItem);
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

    #[Route('/add', name: '_add')]
    #[IsGranted('ROLE_ADMIN')]
    public function addAction(EntityManagerInterface $em, Request $request): Response
    {
        $product = new Product();
        $form = $this->createForm(ProductType::class, $product);
        $form->add('send', SubmitType::class, ['label'=>'Ajouter']);
        $form->handleRequest($request);

        if($form->isSubmitted() && $form->isValid()) {
            $em->persist($product);
            $em->flush();
            $this->addFlash('info', 'Produit ajouté avec succès');
            return $this->redirectToRoute('home');
        }

        if($form->isSubmitted()){
            $this->addFlash('info', "formulaire d'ajout incorrect");
        }

        $args = array("form" => $form->createView());

        return $this->render("Product/Add.html.twig", $args);
    }

}
