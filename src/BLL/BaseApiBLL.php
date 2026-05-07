<?php

namespace App\BLL;

use Doctrine\ORM\EntityManagerInterface;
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
        $this->validator->validate($entity);

        $this->entityManager->persist($entity);
        $this->entityManager->flush();

        return $this->toArray($entity);
    }
}
