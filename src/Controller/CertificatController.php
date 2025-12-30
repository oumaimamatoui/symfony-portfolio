<?php

namespace App\Controller;

use App\Entity\Certificat;
use App\Form\CertificatType;
use App\Repository\CertificatRepository; // Import the repository
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
// No need for Sensio\Bundle\FrameworkExtraBundle\Configuration\ParamConverter

#[Route('/admin/certificat')]
class CertificatController extends AbstractController
{
    private EntityManagerInterface $entityManager;
    private CertificatRepository $certificatRepository; // Add repository property

    // Inject EntityManagerInterface and CertificatRepository
    public function __construct(EntityManagerInterface $entityManager, CertificatRepository $certificatRepository)
    {
        $this->entityManager = $entityManager;
        $this->certificatRepository = $certificatRepository; // Initialize it
    }

    #[Route('/', name: 'certificat_index', methods: ['GET'])]
    public function index(): Response
    {
        $certificats = $this->certificatRepository // Use the injected repository
            ->findBy([], ['dateObtention' => 'DESC']);

        return $this->render('certificat/index.html.twig', [
            'certificats' => $certificats,
        ]);
    }

    #[Route('/new', name: 'certificat_new', methods: ['GET', 'POST'])]
    public function new(Request $request): Response
    {
        $certificat = new Certificat();
        $form = $this->createForm(CertificatType::class, $certificat);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->entityManager->persist($certificat);
            $this->entityManager->flush();

            $this->addFlash('success', 'Le certificat a été ajouté avec succès !');
            return $this->redirectToRoute('certificat_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('certificat/new.html.twig', [
            'certificat' => $certificat,
            'form' => $form->createView(),
        ]);
    }

    #[Route('/{id<\d+>}', name: 'certificat_show', methods: ['GET'])]
    public function show(int $id): Response // Changed to int $id
    {
        $certificat = $this->certificatRepository->find($id); // Manual fetch

        if (!$certificat) {
            throw $this->createNotFoundException('Aucun certificat trouvé pour l\'id '.$id);
        }

        return $this->render('certificat/show.html.twig', [
            'certificat' => $certificat,
        ]);
    }

    #[Route('/{id<\d+>}/edit', name: 'certificat_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, int $id): Response // Changed to int $id
    {
        $certificat = $this->certificatRepository->find($id); // Manual fetch

        if (!$certificat) {
            throw $this->createNotFoundException('Aucun certificat trouvé pour l\'id '.$id);
        }

        $form = $this->createForm(CertificatType::class, $certificat);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->entityManager->flush();
            $this->addFlash('success', 'Le certificat a été modifié avec succès !');
            return $this->redirectToRoute('certificat_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('certificat/edit.html.twig', [
            'certificat' => $certificat,
            'form' => $form->createView(),
        ]);
    }

    #[Route('/{id<\d+>}/delete', name: 'certificat_delete', methods: ['POST'])]
    public function delete(Request $request, int $id): Response // Changed to int $id
    {
        $certificat = $this->certificatRepository->find($id); // Manual fetch

        if (!$certificat) {
            $this->addFlash('info', 'Le certificat à supprimer n\'a pas été trouvé (ID: '.$id.').');
            return $this->redirectToRoute('certificat_index', [], Response::HTTP_SEE_OTHER);
        }

        if ($this->isCsrfTokenValid('delete'.$certificat->getId(), $request->request->get('_token'))) {
            $this->entityManager->remove($certificat);
            $this->entityManager->flush();
            $this->addFlash('success', 'Le certificat "' . $certificat->getTitre() . '" a été supprimé avec succès.');
        } else {
            $this->addFlash('danger', 'Jeton CSRF invalide. La suppression a échoué.');
        }

        return $this->redirectToRoute('certificat_index', [], Response::HTTP_SEE_OTHER);
    }
}