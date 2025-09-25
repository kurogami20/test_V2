<?php

namespace App\Controller;

use Symfony\Component\HttpFoundation\Response;

use Symfony\Component\Routing\Attribute\Route;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;


class HomePage extends AbstractController
{
    #[Route('/', name: 'home')]
    public function home(): Response
    {
        $pageTitle = 'Le Boost digital';

        return $this->render('home.html.twig', [
            'page_Title' => $pageTitle
        ]);
    }
}
