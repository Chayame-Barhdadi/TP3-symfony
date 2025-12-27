<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;

class ProductController extends AbstractController
{
    #[Route('/product', name: 'product_page')]
    public function index(Request $request): Response
    {
        $form = $this->createFormBuilder()
            ->add('quantity', IntegerType::class, [
                'attr' => [
                    'placeholder' => 'Quantity',
                    'class' => 'form-control',
                    'min' => 1,
                    'max' => 10,
                    'style' => 'max-width: 100px;'
                ]
            ])
            ->add('color', ChoiceType::class, [
                'choices' => [
                    'Matte Black' => 'black',
                    'Pearl White' => 'white',
                    'Silver' => 'silver',
                ],
                'label' => 'Select Color',
                'placeholder' => 'Select Color',
                'attr' => [
                    'class' => 'form-select',
                    'style' => 'max-width: 200px;'
                ]
            ])
            ->add('submit', SubmitType::class, [
                'label' => 'Add to Cart',
                'attr' => [
                    'class' => 'btn btn-primary btn-lg'
                ]
            ])
            ->getForm();

        $form->handleRequest($request);

        return $this->render('product/show.html.twig', [
            'form' => $form->createView(),
        ]);
    }
}
