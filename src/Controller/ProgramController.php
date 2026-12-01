<?php
namespace App\Controller;

use App\Service\Slugify;
use App\Form\ProgramType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use App\Entity\Episode;
use App\Entity\Season;
use Symfony\Bridge\Doctrine\Attribute\MapEntity;
use App\Entity\Program;
use App\Repository\SeasonRepository;
use App\Repository\ProgramRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/program', name: 'program_')]
class ProgramController extends AbstractController
{
    #[Route('/', name: 'index')]
    public function index(ProgramRepository $programRepository): Response
    {
        $programs = $programRepository->findAll();

        return $this->render('program/index.html.twig', [
            'website' => 'Donkey Séries',
            'programs' => $programs,
        ]);
    }
    #[Route('/new', name: 'new')]
    public function new(Request $request, EntityManagerInterface $entityManager, Slugify $slugify): Response
    {
        $program = new Program();
        $form = $this->createForm(ProgramType::class, $program);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $slug = $slugify->generate($program->getTitle());
            $program->setSlug($slug);

            $entityManager->persist($program);
            $entityManager->flush();

            return $this->redirectToRoute('program_index');
        }

        return $this->render('program/new.html.twig', [
            'form' => $form,
        ]);
    }
    #[Route('/{slug}', name: 'show', methods: ['GET'])]
    public function show(#[MapEntity(mapping: ['slug' => 'slug'])] Program $program): Response
    {
        $seasons = $program->getSeasons();

        return $this->render('program/show.html.twig', [
            'program' => $program,
            'seasons' => $seasons,
        ]);
    }

    #[Route('/{programSlug}/seasons/{seasonId}', name: 'season_show', requirements: ['seasonId' => '\d+'], methods: ['GET'])]
    public function showSeason (#[MapEntity(mapping: ['programSlug' => 'slug'])] Program $program, #[MapEntity(id: 'seasonId')] Season $season): Response
    {
        return $this->render('program/season_show.html.twig', [
            'program' => $program,
            'season' => $season,
        ]);
    }
    #[Route('/{programSlug}/season/{seasonId}/episode/{episodeSlug}', name: 'episode_show', requirements: ['seasonId' => '\d+'], methods: ['GET'])]
    public function showEpisode(#[MapEntity(mapping: ['programSlug' => 'slug'])] Program $program, #[MapEntity(id: 'seasonId')] Season $season, #[MapEntity(mapping: ['episodeSlug' => 'slug'])] Episode $episode): Response
    {
        return $this->render('program/episode_show.html.twig', [
            'program' => $program,
            'season' => $season,
            'episode' => $episode,
        ]);
    }
}
