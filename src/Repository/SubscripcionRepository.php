<?php

namespace App\Repository;

use App\Entity\Subscripcion;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Subscripcion>
 *
 * @method Subscripcion|null find($id, $lockMode = null, $lockVersion = null)
 * @method Subscripcion|null findOneBy(array $criteria, array $orderBy = null)
 * @method Subscripcion[]    findAll()
 * @method Subscripcion[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class SubscripcionRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Subscripcion::class);
    }

//    /**
//     * @return Subscripcion[] Returns an array of Subscripcion objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('s')
//            ->andWhere('s.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('s.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?Subscripcion
//    {
//        return $this->createQueryBuilder('s')
//            ->andWhere('s.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
