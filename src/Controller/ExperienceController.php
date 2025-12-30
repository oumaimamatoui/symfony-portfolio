<?php

namespace App\Controller;

use App\Entity\Experience;
use App\Form\ExperienceType;
use App\Repository\ExperienceRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/admin/experience')]
class ExperienceController extends AbstractController
{
    private EntityManagerInterface $entityManager;
    private ExperienceRepository $experienceRepository;

    public function __construct(EntityManagerInterface $entityManager, ExperienceRepository $experienceRepository)
    {
        $this->entityManager = $entityManager;
        $this->experienceRepository = $experienceRepository;
    }

    #[Route('/', name: 'experience_index', methods: ['GET'])]
    public function index(): Response
    {
        $experiences = $this->experienceRepository->findBy([], ['startdate' => 'DESC']);
        return $this->render('experience/index.html.twig', [
            'experiences' => $experiences,
        ]);
    }

    #[Route('/new', name: 'experience_new', methods: ['GET', 'POST'])]
    public function new(Request $request): Response
    {
        $experience = new Experience();
        $form = $this->createForm(ExperienceType::class, $experience);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->entityManager->persist($experience);
            $this->entityManager->flush();
            $this->addFlash('success', 'Nouvelle expérience "' . $experience->getTitle() . '" ajoutée avec succès.');
            return $this->redirectToRoute('experience_index', [], Response::HTTP_SEE_OTHER);
        }

        if ($form->isSubmitted() && !$form->isValid()) {
             $this->addFlash('danger', 'Le formulaire contient des erreurs. Veuillez vérifier les champs.');
        }

        return $this->render('experience/new.html.twig', [
            'experience' => $experience,
            'form' => $form->createView(),
        ]);
    }

    #[Route('/{id<\d+>}', name: 'experience_show', methods: ['GET'])]
    public function show(int $id): Response // Or Experience $experience with ParamConverter
    {
        $experience = $this->experienceRepository->find($id);

        if (!$experience) {
            throw $this->createNotFoundException('Aucune expérience trouvée pour l\'ID '.$id);
        }

        return $this->render('experience/show.html.twig', [
            'experience' => $experience,
        ]);
    }

    #[Route('/{id<\d+>}/edit', name: 'experience_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, int $id): Response // Or Experience $experience
    {
        $experience = $this->experienceRepository->find($id);

        if (!$experience) {
            throw $this->createNotFoundException('Aucune expérience trouvée pour l\'ID '.$id);
        }

        $form = $this->createForm(ExperienceType::class, $experience);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->entityManager->flush(); // No need to persist for an existing entity
            $this->addFlash('success', 'L\'expérience "' . $experience->getTitle() . '" a été modifiée avec succès.');
            return $this->redirectToRoute('experience_index', [], Response::HTTP_SEE_OTHER);
        }

        if ($form->isSubmitted() && !$form->isValid()) {
             $this->addFlash('danger', 'Le formulaire contient des erreurs. Veuillez vérifier les champs.');
        }

        return $this->render('experience/edit.html.twig', [
            'experience' => $experience,
            'form' => $form->createView(),
        ]);
    }

    #[Route('/{id<\d+>}/delete', name: 'experience_delete', methods: ['POST'])]
    public function delete(Request $request, int $id): Response // Or Experience $experience
    {
        $experience = $this->experienceRepository->find($id);

        if (!$experience) {
            $this->addFlash('warning', 'L\'expérience à supprimer n\'a pas été trouvée (ID: '.$id.').');
            return $this->redirectToRoute('experience_index', [], Response::HTTP_SEE_OTHER);
        }

        if ($this->isCsrfTokenValid('delete'.$experience->getId(), $request->request->get('_token'))) {
            $experienceTitle = $experience->getTitle(); // Get title before removing
            $this->entityManager->remove($experience);
            $this->entityManager->flush();
            $this->addFlash('success', 'L\'expérience "' . $experienceTitle . '" a été supprimée avec succès.');
        } else {
            $this->addFlash('danger', 'Jeton CSRF invalide. La suppression de l\'expérience a échoué.');
        }

        return $this->redirectToRoute('experience_index', [], Response::HTTP_SEE_OTHER);
    }
}