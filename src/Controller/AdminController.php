<?php

namespace App\Controller;

use App\Entity\User;
use App\Entity\Animal;
use App\Entity\Nourriture;
use App\Entity\Accessoire;
use App\Entity\Annonce;
use App\Repository\UserRepository;
use App\Repository\AnimalRepository;
use App\Repository\NourritureRepository;
use App\Repository\AccessoireRepository;
use App\Repository\AnnonceRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Core\Encoder\UserPasswordEncoderInterface;

/**
 * @Route("/admin")
 */
class AdminController extends AbstractController
{
    /**
     * @Route("/dashboard", name="app_admin_dashboard")
     */
    public function dashboard(
        UserRepository $userRepository,
        AnimalRepository $animalRepository,
        NourritureRepository $nourritureRepository,
        AccessoireRepository $accessoireRepository,
        AnnonceRepository $annonceRepository
    ): Response {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');

        $stats = [
            'total_users' => count($userRepository->findAll()),
            'total_admins' => count($userRepository->findByRole('ROLE_ADMIN')),
            'total_animals' => count($animalRepository->findAll()),
            'total_nourriture' => count($nourritureRepository->findAll()),
            'total_accessoires' => count($accessoireRepository->findAll()),
            'annonces_en_attente' => count($annonceRepository->findBy(['statut' => 'en_attente'])),
        ];

        $derniers_users = $userRepository->findBy([], ['id' => 'DESC'], 5);
        $derniers_animaux = $animalRepository->findBy([], ['id' => 'DESC'], 5);

        return $this->render('admin/dashboard.html.twig', [
            'stats' => $stats,
            'derniers_users' => $derniers_users,
            'derniers_animaux' => $derniers_animaux,
        ]);
    }

    /**
     * @Route("/animaux", name="app_admin_animaux")
     */
    public function animaux(AnimalRepository $animalRepository): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');
        
        $animaux = $animalRepository->findAll();

        return $this->render('admin/animaux.html.twig', [
            'animaux' => $animaux,
        ]);
    }

    /**
     * @Route("/nourriture", name="app_admin_nourriture")
     */
    public function nourriture(NourritureRepository $nourritureRepository): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');
        
        $nourritures = $nourritureRepository->findAll();

        return $this->render('admin/nourriture.html.twig', [
            'nourritures' => $nourritures,
        ]);
    }

    /**
     * @Route("/accessoires", name="app_admin_accessoires")
     */
    public function accessoires(AccessoireRepository $accessoireRepository): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');
        
        $accessoires = $accessoireRepository->findAll();

        return $this->render('admin/accessoires.html.twig', [
            'accessoires' => $accessoires,
        ]);
    }

    /**
     * @Route("/users", name="app_admin_users")
     */
    public function users(UserRepository $userRepository): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');
        
        $users = $userRepository->findAll();

        return $this->render('admin/users.html.twig', [
            'users' => $users,
        ]);
    }

    /**
     * @Route("/user/{id}/toggle-role", name="app_admin_user_toggle_role")
     */
    public function toggleUserRole(User $user, EntityManagerInterface $em): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');

        $roles = $user->getRoles();
        
        if (in_array('ROLE_ADMIN', $roles)) {
            $user->setRoles(['ROLE_USER']);
            $this->addFlash('success', 'Rôle admin retiré avec succès.');
        } else {
            $user->setRoles(['ROLE_USER', 'ROLE_ADMIN']);
            $this->addFlash('success', 'Rôle admin ajouté avec succès.');
        }

        $em->persist($user);
        $em->flush();

        return $this->redirectToRoute('app_admin_users');
    }

    /**
     * @Route("/user/{id}/delete", name="app_admin_user_delete")
     */
    public function deleteUser(User $user, EntityManagerInterface $em): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');

        $em->remove($user);
        $em->flush();

        $this->addFlash('success', 'Utilisateur supprimé avec succès.');

        return $this->redirectToRoute('app_admin_users');
    }

    /**
     * @Route("/animal/{id}/delete", name="app_admin_animal_delete")
     */
    public function deleteAnimal(Animal $animal, EntityManagerInterface $em): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');

        $em->remove($animal);
        $em->flush();

        $this->addFlash('success', 'Animal supprimé avec succès.');

        return $this->redirectToRoute('app_admin_animaux');
    }

    /**
     * @Route("/nourriture/{id}/delete", name="app_admin_nourriture_delete")
     */
    public function deleteNourriture(Nourriture $nourriture, EntityManagerInterface $em): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');

        $em->remove($nourriture);
        $em->flush();

        $this->addFlash('success', 'Nourriture supprimée avec succès.');

        return $this->redirectToRoute('app_admin_nourriture');
    }

    /**
     * @Route("/accessoire/{id}/delete", name="app_admin_accessoire_delete")
     */
    public function deleteAccessoire(Accessoire $accessoire, EntityManagerInterface $em): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');

        $em->remove($accessoire);
        $em->flush();

        $this->addFlash('success', 'Accessoire supprimé avec succès.');

        return $this->redirectToRoute('app_admin_accessoires');
    }

    /**
     * @Route("/annonces", name="app_admin_annonces")
     */
    public function annonces(AnnonceRepository $annonceRepository): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');

        $annonces = $annonceRepository->findBy([], ['id' => 'DESC']);

        return $this->render('admin/annonces.html.twig', [
            'annonces' => $annonces,
        ]);
    }

    /**
     * @Route("/annonce/accepter/{id}", name="app_admin_annonce_accepter")
     */
    public function accepterAnnonce(Annonce $annonce, EntityManagerInterface $em): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');

        // Créer l'entité correspondante selon le type
        if ($annonce->getType() === 'animal') {
            $animal = new Animal();
            $animal->setNom($annonce->getTitre());
            $animal->setType($annonce->getCategorie());
            $animal->setPrix($annonce->getPrix());
            $animal->setDescription($annonce->getDescription());
            $animal->setImage($annonce->getImage());
            $animal->setStock($annonce->getStock());
            $em->persist($animal);
        } elseif ($annonce->getType() === 'nourriture') {
            $nourriture = new Nourriture();
            $nourriture->setNom($annonce->getTitre());
            $nourriture->setTypeAnimal($annonce->getCategorie());
            $nourriture->setPrix($annonce->getPrix());
            $nourriture->setDescription($annonce->getDescription());
            $nourriture->setImage($annonce->getImage());
            $nourriture->setStock($annonce->getStock());
            $nourriture->setPoids($annonce->getPoids());
            $em->persist($nourriture);
        } elseif ($annonce->getType() === 'accessoire') {
            $accessoire = new Accessoire();
            $accessoire->setNom($annonce->getTitre());
            $accessoire->setCategorie($annonce->getCategorie());
            $accessoire->setPrix($annonce->getPrix());
            $accessoire->setDescription($annonce->getDescription());
            $accessoire->setImage($annonce->getImage());
            $accessoire->setStock($annonce->getStock());
            $em->persist($accessoire);
        }

        $annonce->setStatut('accepte');
        $annonce->setDateValidation(new \DateTime());

        $em->flush();

        $this->addFlash('success', 'Annonce acceptée et ajoutée au catalogue !');

        return $this->redirectToRoute('app_admin_annonces');
    }

    /**
     * @Route("/annonce/refuser/{id}", name="app_admin_annonce_refuser")
     */
    public function refuserAnnonce(Annonce $annonce, EntityManagerInterface $em): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');

        $annonce->setStatut('refuse');
        $annonce->setDateValidation(new \DateTime());

        $em->flush();

        $this->addFlash('success', 'Annonce refusée.');

        return $this->redirectToRoute('app_admin_annonces');
    }

    /**
     * @Route("/profile", name="app_admin_profile")
     */
    public function profile(
        Request $request,
        EntityManagerInterface $em,
        UserPasswordEncoderInterface $passwordEncoder
    ): Response {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');

        $user = $this->getUser();

        if ($request->isMethod('POST')) {
            $user->setNom($request->request->get('nom'));
            $user->setPrenom($request->request->get('prenom'));
            $user->setTelephone($request->request->get('telephone'));
            $user->setAdresse($request->request->get('adresse'));

            $newPassword = $request->request->get('new_password');
            if ($newPassword) {
                $encodedPassword = $passwordEncoder->encodePassword($user, $newPassword);
                $user->setPassword($encodedPassword);
            }

            $em->persist($user);
            $em->flush();

            $this->addFlash('success', 'Profil mis à jour avec succès.');

            return $this->redirectToRoute('app_admin_profile');
        }

        return $this->render('admin/profile.html.twig');
    }
}