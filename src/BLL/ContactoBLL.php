<?php

namespace App\BLL;

use App\Entity\Contacto;
use App\Repository\CiudadRepository;

class ContactoBLL extends BaseApiBLL
{


    /**
     * @throws \Exception
     */
    public function toArray($entity): ?array
    {
        if(is_null($entity))
            return null;

        if(!$entity instanceof Contacto)
            throw new \Exception("La entidad $entity no es un contacto");

        return [
            'id' => $entity->getId(),
            'nombre' => $entity->getNombre(),
            'telefono' => $entity->getTelefono(),
            'edad' => $entity->getEdad(),
            'ciudad' => $entity->getCiudad(),
            'fecha' => $entity->getFechaAlta()

        ];
    }
    public function __construct(
        private CiudadRepository $ciudadRepository
    )
    {}
    public function nuevoContacto(
        string $nombre,
        string $telefono,
        int $edad,
        int $idCiudad
    ): Contacto
    {
        $contacto = new Contacto();
        $contacto->setNombre($nombre);
        $contacto->setTelefono($telefono);
        $contacto->setEdad($edad);

        $ciudad = $this->ciudadRepository->find($idCiudad);
        $contacto->setCiudad($ciudad);

        return $this->guardarValidando($contacto);
    }
}
