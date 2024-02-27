<?php

namespace App\Repository;

use App\Entity\NoMeGusta;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<NoMeGusta>
 *
 * @method NoMeGusta|null find($id, $lockMode = null, $lockVersion = null)
 * @method NoMeGusta|null findOneBy(array $criteria, array $orderBy = null)
 * @method NoMeGusta[]    findAll()
 * @method NoMeGusta[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class NoMeGustaRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, NoMeGusta::class);
    }
}
