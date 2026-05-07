<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\Contacto;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class PagesController extends AbstractController
{
    #[Route('/pages', name: 'app_homepage')]
    public function index(EntityManagerInterface $entityManager, Request $request): Response
    {
        $search = $request->request->get('search');
        $phone = $request->request->get('phone');

        $contactosRepository = $entityManager->getRepository(Contacto::class);

        $contactos = $contactosRepository->findByNombreOTelefono($search);



        return $this->render('index.html.twig', [ 'contactos' => $contactos ]);
    }

    #[Route('/pages/acercade', name: 'app_about')]
    public function acercade(): Response
    {
        return $this->render('acerca_de.html.twig');
    }
}
