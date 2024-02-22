<?php

namespace App\Repository;

use App\Entity\EtiquetaVideo;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<EtiquetaVideo>
 *
 * @method EtiquetaVideo|null find($id, $lockMode = null, $lockVersion = null)
 * @method EtiquetaVideo|null findOneBy(array $criteria, array $orderBy = null)
 * @method EtiquetaVideo[]    findAll()
 * @method EtiquetaVideo[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class EtiquetaVideoRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, EtiquetaVideo::class);
    }

}
