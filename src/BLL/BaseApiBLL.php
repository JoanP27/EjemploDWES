<?php

namespace App\BLL;

use Cassandra\Exception\ValidationException;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;
use Symfony\Component\Validator\Validator\ValidatorInterface;

abstract class BaseApiBLL
{
    public function __construct(
        private EntityManagerInterface $entityManager,
        private ValidatorInterface $validator
    )
    {}

    public abstract function toArray($entity): ?array;

    protected function guardarValidando($entity)
    {
        $errors = $this->validator->validate($entity);
        if(count($errors > 0)) {
            throw new BadRequestHttpException("Errores:".implode(",", $errors));
        }

        $this->entityManager->persist($entity);
        $this->entityManager->flush();

        return $this->toArray($entity);
    }
}
