<?php

namespace App\Repository;

use App\Entity\MeGusta;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<MeGusta>
 *
 * @method MeGusta|null find($id, $lockMode = null, $lockVersion = null)
 * @method MeGusta|null findOneBy(array $criteria, array $orderBy = null)
 * @method MeGusta[]    findAll()
 * @method MeGusta[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class MeGustaRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, MeGusta::class);
    }
}
