<?php

namespace App\Controller;

use App\Entity\User;
use App\Form\ProfessionalProfileType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/pro')]
#[IsGranted('ROLE_PRO')]
class ProProfileController extends AbstractController
{
    #[Route('/profile', name: 'app_pro_profile')]
    public function profile(): Response
    {
        /** @var User $user */
        $user = $this->getUser();
        $professional = $user->getProfessional();

        if (!$professional) {
            throw $this->createNotFoundException('Profil professionnel non trouvé');
        }

        return $this->render('pro/profile.html.twig', [
            'professional' => $professional,
        ]);
    }

    #[Route('/profile/edit', name: 'app_pro_profile_edit')]
    public function edit(Request $request, EntityManagerInterface $entityManager): Response
    {
        /** @var User $user */
        $user = $this->getUser();
        $professional = $user->getProfessional();

        if (!$professional) {
            throw $this->createNotFoundException('Profil professionnel non trouvé');
        }

        $form = $this->createForm(ProfessionalProfileType::class, $professional);

        // Pré-remplir le champ des zones d'intervention (array vers string)
        $form->get('serviceZipCodesString')->setData(
            implode(', ', $professional->getServiceZipCodes())
        );

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Traiter les zones d'intervention (string vers array)
            $serviceZipCodesString = $form->get('serviceZipCodesString')->getData();

            if ($serviceZipCodesString) {
                $serviceZipCodes = array_map('trim', explode(',', $serviceZipCodesString));
                // Filtrer les valeurs vides et supprimer les doublons
                $serviceZipCodes = array_unique(array_filter($serviceZipCodes));
                $professional->setServiceZipCodes($serviceZipCodes);
            } else {
                // Si vide, utiliser au moins le code postal du pro
                $professional->setServiceZipCodes([$professional->getZipCode()]);
            }

            $entityManager->flush();

            $this->addFlash('success', 'Profil mis à jour avec succès !');
            return $this->redirectToRoute('app_pro_profile');
        }

        return $this->render('pro/profile_edit.html.twig', [
            'professional' => $professional,
            'form' => $form->createView(),
        ]);
    }
}
