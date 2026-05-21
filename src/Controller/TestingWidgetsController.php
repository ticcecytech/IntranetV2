<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class TestingWidgetsController extends AbstractController
{
    /**
     * @Route("/testing/widgets", name="app_testing_widgets")
     */
    public function index(): Response
    {
        return $this->render('testing_widgets/index.html.twig', []);
    }
}
