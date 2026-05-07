<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;
use \Symfony\Component\HttpFoundation\Request;
class BaseApiController extends AbstractController
{
    public function getContent(Request $request): array
    {
        $data = json_decode($request->getContent(), true);
        if(is_null($data)){
            throw new BadRequestHttpException("No se han recibido los datos");
        }
        return $data;
    }
}
