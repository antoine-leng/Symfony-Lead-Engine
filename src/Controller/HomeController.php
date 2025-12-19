<?php

namespace App\Controller;

use App\Repository\SpecialtyRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(SpecialtyRepository $specialtyRepository): Response
    {
        // Si l'utilisateur est un professionnel, rediriger vers la homepage pro
        if ($this->isGranted('ROLE_PRO')) {
            return $this->redirectToRoute('app_pro_home');
        }

        $specialties = $specialtyRepository->findAll();

        return $this->render('home/index.html.twig', [
            'specialties' => $specialties,
        ]);
    }
}
