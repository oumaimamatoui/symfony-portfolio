<?php

namespace App\Controller;

use App\Entity\Competence;
use App\Form\CompetenceType;
use App\Repository\CompetenceRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/admin/competence')]
class CompetenceController extends AbstractController
{
    private EntityManagerInterface $entityManager;
    private CompetenceRepository $competenceRepository;

    public function __construct(EntityManagerInterface $entityManager, CompetenceRepository $competenceRepository)
    {
        $this->entityManager = $entityManager;
        $this->competenceRepository = $competenceRepository;
    }

    #[Route('/', name: 'competence_index', methods: ['GET'])]
    public function index(): Response
    {
        $competences = $this->competenceRepository->findBy([], ['name' => 'ASC']); // Example ordering
        
        return $this->render('competence/index.html.twig', [
            'competences' => $competences,
        ]);
    }

    #[Route('/new', name: 'competence_new', methods: ['GET', 'POST'])]
    public function new(Request $request): Response
    {
        $competence = new Competence();
        $form = $this->createForm(CompetenceType::class, $competence); 
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->entityManager->persist($competence);
            $this->entityManager->flush();
            
            $this->addFlash('success', 'La compétence "' . $competence->getName() . '" a été ajoutée avec succès!');
            return $this->redirectToRoute('competence_index', [], Response::HTTP_SEE_OTHER);
        }

        // If form is submitted but not valid, errors are handled by the form component
        // and displayed in Twig. Optionally, add a generic error flash:
        if ($form->isSubmitted() && !$form->isValid()) {
             $this->addFlash('danger', 'Le formulaire contient des erreurs. Veuillez vérifier les champs.');
        }

        return $this->render('competence/new.html.twig', [
            'competence' => $competence,
            'form' => $form->createView(),
        ]);
    }

    #[Route('/{id<\d+>}', name: 'competence_show', methods: ['GET'])]
    public function show(int $id): Response // Or Competence $competence if using param converter
    {
        $competence = $this->competenceRepository->find($id);

        if (!$competence) {
            throw $this->createNotFoundException('Aucune compétence trouvée pour l\'ID '.$id);
        }

        return $this->render('competence/show.html.twig', [
            'competence' => $competence,
        ]);
    }

    #[Route('/{id<\d+>}/edit', name: 'competence_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, int $id): Response // Or Competence $competence
    {
        $competence = $this->competenceRepository->find($id);

        if (!$competence) {
            throw $this->createNotFoundException('Aucune compétence trouvée pour l\'ID '.$id);
        }

        $form = $this->createForm(CompetenceType::class, $competence);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->entityManager->flush();
            $this->addFlash('success', 'La compétence "' . $competence->getName() . '" a été modifiée avec succès!');
            return $this->redirectToRoute('competence_index', [], Response::HTTP_SEE_OTHER);
        }

        // If form is submitted but not valid, errors are handled by the form component
        // and displayed in Twig. Optionally, add a generic error flash:
        if ($form->isSubmitted() && !$form->isValid()) {
             $this->addFlash('danger', 'Le formulaire contient des erreurs. Veuillez vérifier les champs.');
        }

        return $this->render('competence/edit.html.twig', [
            'competence' => $competence,
            'form' => $form->createView(),
        ]);
    }

    #[Route('/{id<\d+>}/delete', name: 'competence_delete', methods: ['POST'])]
    public function delete(Request $request, int $id): Response // Or Competence $competence
    {
        $competence = $this->competenceRepository->find($id);

        if (!$competence) {
            $this->addFlash('warning', 'La compétence à supprimer n\'a pas été trouvée (ID: '.$id.').');
            return $this->redirectToRoute('competence_index', [], Response::HTTP_SEE_OTHER);
        }

        // Note: The 'delete'.$competence->getId() token name is a common convention for _delete_form.html.twig
        if ($this->isCsrfTokenValid('delete'.$competence->getId(), $request->request->get('_token'))) {
            $competenceName = $competence->getName(); // Get name before removing
            $this->entityManager->remove($competence);
            $this->entityManager->flush();
            $this->addFlash('success', 'La compétence "' . $competenceName . '" a été supprimée avec succès.');
        } else {
            $this->addFlash('danger', 'Jeton CSRF invalide. La suppression de la compétence a échoué.');
        }

        return $this->redirectToRoute('competence_index', [], Response::HTTP_SEE_OTHER);
    }
}