<?php

declare(strict_types=1);

namespace App\Controller\Api;

use App\BLL\ContactoBLL;
use App\Controller\BaseApiController;
use \Symfony\Component\HttpFoundation\Request;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class ContactoApiController extends BaseApiController
{
    #[Route(
        '/contactos.{_format}',
        name: 'post_contactos',
        requirements: ['_format' => 'json'],
        defaults: ['_format' => 'json'],
        methods: ['POST']
    )]
    public function post(Request $request, ContactoBLL $contactoBLL): Response
    {
        $data = $this->getContent($request);
        $contacto = $contactoBLL->nuevoContacto($data['nombre']);
        return $this->getResponse($contacto, Response::HTTP_CREATED);
    }
}
