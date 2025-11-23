<?php

namespace App\Controller;

use App\Repository\AccessoireRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class AccessoireController extends AbstractController
{
    #[Route('/accessoires', name: 'app_accessoires')]
    public function index(AccessoireRepository $accessoireRepository): Response
    {
        $accessoires = $accessoireRepository->findAll();
        
        return $this->render('accessoire/index.html.twig', [
            'accessoires' => $accessoires,
        ]);
    }
}