<?php

namespace App\Controller;

use App\Entity\Professional;
use App\Entity\User;
use App\Form\RegistrationFormType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;

class SecurityController extends AbstractController
{
    #[Route('/login', name: 'app_login')]
    public function login(AuthenticationUtils $authenticationUtils): Response
    {
        $error = $authenticationUtils->getLastAuthenticationError();
        $lastUsername = $authenticationUtils->getLastUsername();

        return $this->render('security/login.html.twig', [
            'last_username' => $lastUsername,
            'error' => $error,
        ]);
    }

    #[Route('/register', name: 'app_register')]
    public function register(
        Request $request,
        UserPasswordHasherInterface $passwordHasher,
        EntityManagerInterface $entityManager
    ): Response {
        $user = new User();
        $form = $this->createForm(RegistrationFormType::class, $user);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $user->setPassword(
                $passwordHasher->hashPassword($user, $form->get('plainPassword')->getData())
            );

            // Récupérer le type d'utilisateur
            $userType = $form->get('userType')->getData();

            if ($userType === 'pro') {
                // INSCRIPTION EN TANT QUE PROFESSIONNEL
                // Un professionnel a UNIQUEMENT le rôle ROLE_PRO (pas ROLE_USER + ROLE_PRO)
                $user->setRoles(['ROLE_PRO']);

                // Créer le profil professionnel
                $professional = new Professional();
                $professional->setUser($user);
                $professional->setCredits(100); // 100 crédits de départ

                // Récupérer et valider les données professionnelles
                $companyName = $form->get('companyName')->getData();
                $zipCode = $form->get('zipCode')->getData();
                $city = $form->get('city')->getData();
                $specialties = $form->get('specialties')->getData();

                if (empty($companyName) || empty($zipCode) || empty($city) || count($specialties) === 0) {
                    $this->addFlash('error', 'Veuillez remplir tous les champs obligatoires pour les professionnels (nom entreprise, code postal, ville, spécialités).');
                    return $this->render('security/register.html.twig', [
                        'registrationForm' => $form->createView(),
                    ]);
                }

                $professional->setCompanyName($companyName);
                $professional->setSiret($form->get('siret')->getData());
                $professional->setDescription($form->get('description')->getData());
                $professional->setAddress($form->get('address')->getData());
                $professional->setZipCode($zipCode);
                $professional->setCity($city);

                // Traiter les zones d'intervention
                $serviceZipCodesString = $form->get('serviceZipCodes')->getData();
                if ($serviceZipCodesString) {
                    $serviceZipCodes = array_map('trim', explode(',', $serviceZipCodesString));
                } else {
                    // Par défaut, inclure le code postal du pro
                    $serviceZipCodes = [$zipCode];
                }
                $professional->setServiceZipCodes($serviceZipCodes);

                // Ajouter les spécialités
                foreach ($specialties as $specialty) {
                    $professional->addSpecialty($specialty);
                }

                $entityManager->persist($professional);
            } else {
                // INSCRIPTION EN TANT QUE PARTICULIER
                // Un particulier a UNIQUEMENT le rôle ROLE_USER (défini automatiquement)
                $user->setRoles([]);  // ROLE_USER sera ajouté automatiquement par la méthode getRoles()
            }

            $entityManager->persist($user);
            $entityManager->flush();

            $successMessage = $userType === 'pro'
                ? 'Compte professionnel créé avec succès ! Vous disposez de 100 crédits pour acheter des leads. Vous pouvez maintenant vous connecter.'
                : 'Compte créé avec succès ! Vous pouvez maintenant vous connecter et demander des devis.';

            $this->addFlash('success', $successMessage);
            return $this->redirectToRoute('app_login');
        }

        return $this->render('security/register.html.twig', [
            'registrationForm' => $form->createView(),
        ]);
    }

    #[Route('/logout', name: 'app_logout')]
    public function logout(): void {}
}
