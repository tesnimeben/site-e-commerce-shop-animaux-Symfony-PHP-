<?php

namespace App\Controller;

use App\Entity\Annonce;
use App\Repository\AnnonceRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

/**
 * @Route("/annonce")
 */
class AnnonceController extends AbstractController
{
    /**
     * @Route("/mes-annonces", name="app_mes_annonces")
     */
    public function mesAnnonces(AnnonceRepository $annonceRepository): Response
    {
        $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');

        $annonces = $annonceRepository->findBy(
            ['user' => $this->getUser()],
            ['dateCreation' => 'DESC']
        );

        return $this->render('annonce/mes_annonces.html.twig', [
            'annonces' => $annonces,
        ]);
    }

    /**
     * @Route("/ajouter", name="app_annonce_ajouter")
     */
    public function ajouter(): Response
    {
        $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');

        return $this->render('annonce/ajouter.html.twig');
    }

    /**
     * @Route("/creer", name="app_annonce_creer", methods={"POST"})
     */
    public function creer(Request $request, EntityManagerInterface $em): Response
    {
        $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');

        $annonce = new Annonce();
        $annonce->setTitre($request->request->get('titre'));
        $annonce->setType($request->request->get('type'));
        $annonce->setDescription($request->request->get('description'));
        $annonce->setPrix($request->request->get('prix'));
        $annonce->setStock($request->request->get('stock'));
        $annonce->setImage($request->request->get('image'));
        $annonce->setCategorie($request->request->get('categorie'));
        $annonce->setPoids($request->request->get('poids'));
        $annonce->setUser($this->getUser());

        $em->persist($annonce);
        $em->flush();

        $this->addFlash('success', 'Votre annonce a été soumise ! Elle sera visible après validation par un administrateur.');

        return $this->redirectToRoute('app_mes_annonces');
    }

    /**
     * @Route("/supprimer/{id}", name="app_annonce_supprimer")
     */
    public function supprimer(Annonce $annonce, EntityManagerInterface $em): Response
    {
        $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');

        // Vérifier que c'est bien l'annonce de l'utilisateur
        if ($annonce->getUser() !== $this->getUser()) {
            throw $this->createAccessDeniedException();
        }

        $em->remove($annonce);
        $em->flush();

        $this->addFlash('success', 'Votre annonce a été supprimée.');

        return $this->redirectToRoute('app_mes_annonces');
    }
}