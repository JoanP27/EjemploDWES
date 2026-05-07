<?php

namespace App\Repository;

use App\Entity\Contacto;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Contacto>
 */
class ContactoRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Contacto::class);
    }

    /**
     * @return Contacto[] Returns an array of Contacto objects
     */
    public function findByNombre(string $nombre, string $telefono): array
    {
        return $this->findBy([
            'nombre' => $nombre,
            'telefono' => $telefono
        ]);
    }


    public function findByNombreOTelefono(?string $texto): array
    {
        $qb = $this->createQueryBuilder('contacto');
        $qb->select('contacto','ciudad');
        if($texto != null || $texto != '') {
            $qb->where('contacto.nombre like :texto');
            $qb->orWhere('contacto.telefono like :texto');
            $qb->setParameter('texto', "%$texto%");
        }

        // Ejemplo de agrupacion de un or tras otro or (x or (y or z))
        //$qb->orWhere($qb->expr()->orX('contacto.nombre like :texto', 'contacto.telefono like :texto'));


        $qb->innerJoin('contacto.ciudad', 'ciudad');


        return $qb->getQuery()->getResult();
    }

    //    /**
    //     * @return Contacto[] Returns an array of Contacto objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('c')
    //            ->andWhere('c.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('c.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?Contacto
    //    {
    //        return $this->createQueryBuilder('c')
    //            ->andWhere('c.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
