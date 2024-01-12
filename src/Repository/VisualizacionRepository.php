<?php

namespace App\Repository;

use App\Entity\Visualizacion;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Visualizacion>
 *
 * @method Visualizacion|null find($id, $lockMode = null, $lockVersion = null)
 * @method Visualizacion|null findOneBy(array $criteria, array $orderBy = null)
 * @method Visualizacion[]    findAll()
 * @method Visualizacion[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class VisualizacionRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Visualizacion::class);
    }

//    /**
//     * @return Visualizacion[] Returns an array of Visualizacion objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('v')
//            ->andWhere('v.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('v.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?Visualizacion
//    {
//        return $this->createQueryBuilder('v')
//            ->andWhere('v.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
