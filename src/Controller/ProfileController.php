<?php

namespace App\Controller;

use App\Entity\Serie;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_USER')]
class ProfileController extends AbstractController
{
    #[Route('/profile', name: 'app_profile')]
    public function index(): Response
    {
        $user = $this->getUser();
        $favoriteSeries = $user->getFavoriteSeries();

        return $this->render('profile/index.html.twig', [
            'user' => $user,
            'favoriteSeries' => $favoriteSeries,
            'favoriteCount' => $favoriteSeries->count(),
        ]);
    }

    #[Route('/profile/favorite/add/{id}', name: 'app_favorite_add', methods: ['POST'])]
    public function addFavorite(Serie $serie, EntityManagerInterface $em): Response
    {
        $user = $this->getUser();

        if (!$user->isFavorite($serie)) {
            $user->addFavoriteSerie($serie);
            $em->flush();
            $this->addFlash('success', 'La série "' . $serie->getNom() . '" a été ajoutée à vos favoris !');
        } else {
            $this->addFlash('info', 'Cette série est déjà dans vos favoris.');
        }

        return $this->redirectToRoute('app_series');
    }

    #[Route('/profile/favorite/remove/{id}', name: 'app_favorite_remove', methods: ['POST'])]
    public function removeFavorite(Serie $serie, EntityManagerInterface $em): Response
    {
        $user = $this->getUser();

        if ($user->isFavorite($serie)) {
            $user->removeFavoriteSerie($serie);
            $em->flush();
            $this->addFlash('success', 'La série "' . $serie->getNom() . '" a été retirée de vos favoris.');
        }

        $referer = $_SERVER['HTTP_REFERER'] ?? $this->generateUrl('app_profile');
        return $this->redirect($referer);
    }
}

