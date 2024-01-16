<?php

namespace App\Repository;

use App\Entity\TokenAcceso;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<TokenAcceso>
 *
 * @method TokenAcceso|null find($id, $lockMode = null, $lockVersion = null)
 * @method TokenAcceso|null findOneBy(array $criteria, array $orderBy = null)
 * @method TokenAcceso[]    findAll()
 * @method TokenAcceso[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class TokenAccesoRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, TokenAcceso::class);
    }

//    /**
//     * @return TokenAcceso[] Returns an array of TokenAcceso objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('t')
//            ->andWhere('t.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('t.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?TokenAcceso
//    {
//        return $this->createQueryBuilder('t')
//            ->andWhere('t.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
