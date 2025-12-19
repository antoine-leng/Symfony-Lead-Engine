<?php

namespace App\Controller;

use App\Entity\QuoteRequest;
use App\Entity\Review;
use App\Form\QuoteRequestType;
use App\Form\ReviewType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

class QuoteController extends AbstractController
{
    #[Route('/quote/new', name: 'app_quote_new')]
    #[IsGranted('ROLE_USER')]
    public function new(
        Request $request,
        EntityManagerInterface $entityManager
    ): Response {
        /** @var \App\Entity\User $user */
        $user = $this->getUser();

        // RÈGLE MÉTIER : Seuls les particuliers peuvent créer des demandes de devis
        if (!$user->canCreateQuoteRequest()) {
            $this->addFlash('error', 'Les professionnels ne peuvent pas créer de demandes de devis. Cette fonctionnalité est réservée aux particuliers.');
            return $this->redirectToRoute('app_pro_dashboard');
        }

        $quoteRequest = new QuoteRequest();
        $form = $this->createForm(QuoteRequestType::class, $quoteRequest);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Double vérification avant la sauvegarde
            if (!$user->canCreateQuoteRequest()) {
                $this->addFlash('error', 'Action non autorisée.');
                return $this->redirectToRoute('app_home');
            }

            $quoteRequest->setUser($user);
            $quoteRequest->setStatus('available'); // Disponible pour tous les pros
            $entityManager->persist($quoteRequest);
            $entityManager->flush();

            $this->addFlash('success', 'Votre demande a été publiée ! Les professionnels qualifiés vont pouvoir la consulter et vous contacter.');

            return $this->redirectToRoute('app_quote_show', ['id' => $quoteRequest->getId()]);
        }

        return $this->render('quote/new.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/quote/{id}', name: 'app_quote_show')]
    #[IsGranted('ROLE_USER')]
    public function show(QuoteRequest $quoteRequest): Response
    {
        /** @var \App\Entity\User $user */
        $user = $this->getUser();

        // RÈGLE MÉTIER : Seul le propriétaire de la demande peut la consulter
        if ($quoteRequest->getUser()->getId() !== $user->getId()) {
            throw $this->createAccessDeniedException('Vous ne pouvez pas accéder à cette demande de devis.');
        }

        // RÈGLE MÉTIER : Les professionnels ne peuvent pas voir les demandes en tant que particulier
        if ($user->isProfessional()) {
            $this->addFlash('error', 'En tant que professionnel, consultez vos leads dans la marketplace.');
            return $this->redirectToRoute('app_pro_marketplace');
        }

        return $this->render('quote/show.html.twig', [
            'quote' => $quoteRequest,
        ]);
    }

    #[Route('/quote/{id}/review', name: 'app_quote_review')]
    #[IsGranted('ROLE_USER')]
    public function review(
        QuoteRequest $quoteRequest,
        Request $request,
        EntityManagerInterface $entityManager
    ): Response {
        /** @var \App\Entity\User $user */
        $user = $this->getUser();

        // RÈGLE MÉTIER : Seul le propriétaire de la demande peut laisser un avis
        if ($quoteRequest->getUser()->getId() !== $user->getId()) {
            throw $this->createAccessDeniedException('Vous ne pouvez pas laisser d\'avis sur cette demande.');
        }

        // RÈGLE MÉTIER : Les professionnels ne peuvent pas laisser d'avis
        if ($user->isProfessional()) {
            $this->addFlash('error', 'Les professionnels ne peuvent pas laisser d\'avis.');
            return $this->redirectToRoute('app_pro_marketplace');
        }

        // Vérifier qu'il n'y a pas déjà un avis
        if ($quoteRequest->getReview()) {
            $this->addFlash('error', 'Vous avez déjà laissé un avis pour cette demande.');
            return $this->redirectToRoute('app_quote_show', ['id' => $quoteRequest->getId()]);
        }

        // Pour laisser un avis, il faut avoir choisi un professionnel
        // (fonctionnalité à implémenter : le particulier choisit parmi les pros qui l'ont contacté)
        $this->addFlash('warning', 'Fonctionnalité en cours de développement : vous pourrez bientôt laisser un avis aux professionnels qui vous auront contacté.');
        return $this->redirectToRoute('app_quote_show', ['id' => $quoteRequest->getId()]);
    }
}
