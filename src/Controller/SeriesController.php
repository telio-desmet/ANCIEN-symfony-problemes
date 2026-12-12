<?php

namespace App\Controller;

use App\Repository\SerieRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class SeriesController extends AbstractController
{
    #[Route('/series', name: 'app_series')]
    public function index(Request $request, SerieRepository $serieRepository): Response
    {
        $query = $request->query->get('query', '');
        $category = $request->query->get('category', '');

        // Récupérer toutes les catégories disponibles
        $categories = $serieRepository->createQueryBuilder('s')
            ->select('DISTINCT s.categorie')
            ->orderBy('s.categorie', 'ASC')
            ->getQuery()
            ->getResult();

        // Extraire les valeurs de catégorie du tableau de résultats
        $categories = array_map(function($item) {
            return $item['categorie'];
        }, $categories);

        // Filtrer les séries selon la recherche et/ou la catégorie
        if ($query && $category) {
            $series = $serieRepository->createQueryBuilder('s')
                ->where('s.nom LIKE :query')
                ->andWhere('s.categorie = :category')
                ->setParameter('query', '%' . $query . '%')
                ->setParameter('category', $category)
                ->getQuery()
                ->getResult();
        } elseif ($query) {
            $series = $serieRepository->searchByNom($query);
        } elseif ($category) {
            $series = $serieRepository->findBy(['categorie' => $category]);
        } else {
            $series = $serieRepository->findAll();
        }

        return $this->render('series/index.html.twig', [
            'controller_name' => 'SeriesController',
            'series' => $series,
            'categories' => $categories,
        ]);
    }

    #[Route('/series/connect', name: 'app_series_connect')]
    #[IsGranted("ROLE_USER")]
    public function add(): Response
    {
        return $this->render('series/series_connect.html.twig', [
            'controller_name' => 'SeriesController',
        ]);
    }

    #[Route('/series/{id}', name: 'app_series_detail', requirements: ['id' => '\\d+'])]
    public function detail(int $id, SerieRepository $serieRepository): Response
    {
        $serie = $serieRepository->find($id);

        if (!$serie) {
            throw $this->createNotFoundException('La série demandée n\'existe pas.');
        }

        return $this->render('series/detail.html.twig', [
            'serie' => $serie,
        ]);
    }

    #[Route('/series/{id}/rate', name: 'app_series_rate', methods: ['POST'], requirements: ['id' => '\\d+'])]
    #[IsGranted("ROLE_USER")]
    public function rate(int $id, Request $request, SerieRepository $serieRepository): Response
    {
        $serie = $serieRepository->find($id);

        if (!$serie) {
            throw $this->createNotFoundException('La série demandée n\'existe pas.');
        }

        $userNote = $request->request->get('user_note');

        // Valider la note
        if ($userNote !== null && is_numeric($userNote)) {
            $userNote = (float) $userNote;

            if ($userNote >= 0 && $userNote <= 10) {
                // Pour l'instant, on affiche juste un message de confirmation
                // Dans une vraie application, on enregistrerait la note de l'utilisateur dans une table séparée
                $this->addFlash('success', sprintf('Merci ! Vous avez attribué la note de %s/10 à "%s".', $userNote, $serie->getNom()));
            } else {
                $this->addFlash('info', 'La note doit être entre 0 et 10.');
            }
        } else {
            $this->addFlash('info', 'Veuillez entrer une note valide.');
        }

        return $this->redirectToRoute('app_series_detail', ['id' => $id]);
    }
}
