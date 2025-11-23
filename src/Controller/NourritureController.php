<?php

namespace App\Controller;

use App\Repository\NourritureRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class NourritureController extends AbstractController
{
    #[Route('/nourriture', name: 'app_nourriture')]
    public function index(NourritureRepository $nourritureRepository): Response
    {
        $nourritures = $nourritureRepository->findAll();
        
        return $this->render('nourriture/index.html.twig', [
            'nourritures' => $nourritures,
        ]);
    }
}