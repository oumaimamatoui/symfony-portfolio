<?php

namespace App\Controller;

use App\Form\ContactFormType;
use App\Repository\CertificatRepository;
use App\Repository\CompetenceRepository;
use App\Repository\ExperienceRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email as SymfonyMimeEmail;
use Symfony\Component\Mime\Address;

class PortfolioController extends AbstractController
{
    #[Route('/', name: 'app_home', methods: ['GET', 'POST'])] 
    public function index(
        Request $request,
        MailerInterface $mailer,
        CertificatRepository $certificatRepository,
        CompetenceRepository $competenceRepository,
        ExperienceRepository $experienceRepository
    ): Response {
        $certificats = $certificatRepository->findBy([], ['dateObtention' => 'DESC']);
        $competences = $competenceRepository->findAll();
        $experiences = $experienceRepository->findBy([], ['startdate' => 'DESC']);
      
        $contactForm = $this->createForm(ContactFormType::class, null, [
            'action' => $this->generateUrl('app_home', ['_fragment' => 'contact']),
            'method' => 'POST',
        ]);
        
        $contactForm->handleRequest($request);

        if ($contactForm->isSubmitted() && $contactForm->isValid()) {
            $data = $contactForm->getData();
            $emailToSend = (new SymfonyMimeEmail())
                ->from(new Address($this->getParameter('app.mail_from_address'), $this->getParameter('app.mail_from_name')))
                ->to(new Address($this->getParameter('app.admin_email')))
                ->replyTo(new Address($data['email'], $data['name']))
                ->subject('Message Portfolio (Accueil): ' . $data['subject'])
                ->html($this->renderView('emails/contact_email.html.twig', [
                    'name' => $data['name'], 
                    'email_from' => $data['email'], 
                    'subject_contact' => $data['subject'], 
                    'message_contact' => $data['message']
                ]));
            try {
                $mailer->send($emailToSend);
                $this->addFlash('success', 'Votre message a bien été envoyé ! Je vous répondrai dès que possible.');
            } catch (\Exception $e) {
                error_log('Erreur envoi email (accueil): ' . $e->getMessage());
                $this->addFlash('danger', 'Une erreur est survenue lors de l\'envoi de votre message. Veuillez réessayer plus tard ou me contacter directement par email.');
            }
            return $this->redirectToRoute('app_home', ['_fragment' => 'contact']);
        }  elseif ($contactForm->isSubmitted() && !$contactForm->isValid()) {
            $this->addFlash('danger', 'Le formulaire contient des erreurs. Veuillez vérifier les champs.');
        }


        return $this->render('portfolio/index.html.twig', [
            'certificats' => $certificats,
            'competences' => $competences,
            'experiences' => $experiences,
            'contactForm' => $contactForm->createView(), 
        ]);
    }


    #[Route('/contact', name: 'app_contact', methods: ['GET', 'POST'])]
    public function contactPage(Request $request, MailerInterface $mailer): Response
    {
        $contactPageForm = $this->createForm(ContactFormType::class);
        $contactPageForm->handleRequest($request);

        if ($contactPageForm->isSubmitted() && $contactPageForm->isValid()) {
            $data = $contactPageForm->getData();
            $emailToSend = (new SymfonyMimeEmail())
                ->from(new Address($this->getParameter('app.mail_from_address'), $this->getParameter('app.mail_from_name')))
                ->to(new Address($this->getParameter('app.admin_email')))
                ->replyTo(new Address($data['email'], $data['name']))
                ->subject('Message (Page Contact): ' . $data['subject'])
                ->html($this->renderView('emails/contact_email.html.twig', [
                    'name' => $data['name'], 
                    'email_from' => $data['email'], 
                    'subject_contact' => $data['subject'], 
                    'message_contact' => $data['message']
                ]));
            try {
                $mailer->send($emailToSend);
                $this->addFlash('success', 'Votre message a bien été envoyé ! Je vous répondrai dès que possible.');
                return $this->redirectToRoute('app_contact'); 
            } catch (\Exception $e) {
                error_log('Erreur envoi email (page contact): ' . $e->getMessage());
                $this->addFlash('danger', 'Une erreur est survenue lors de l\'envoi de votre message. Veuillez réessayer plus tard ou me contacter directement par email.');
            }
        } elseif ($contactPageForm->isSubmitted() && !$contactPageForm->isValid()){
             $this->addFlash('danger', 'Le formulaire contient des erreurs. Veuillez vérifier les champs.');
        }


        return $this->render('portfolio/contact_page.html.twig', [
            'contactPageForm' => $contactPageForm->createView(),
        ]);
    }
}