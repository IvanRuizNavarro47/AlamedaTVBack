<?php

namespace App\Repository;

use App\Entity\Usuario;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Usuario>
 *
 * @method Usuario|null find($id, $lockMode = null, $lockVersion = null)
 * @method Usuario|null findOneBy(array $criteria, array $orderBy = null)
 * @method Usuario[]    findAll()
 * @method Usuario[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class UsuarioRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Usuario::class);
    }

    public function usernameExists($username): int
    {
        return $this->createQueryBuilder('u')
            ->select('COUNT(u.id)') // Selecciona la cuenta de las filas
            ->andWhere('u.username = :username')
            ->setParameter('username', $username)
            ->getQuery()
            ->getSingleScalarResult(); // Obtiene un solo resultado escalar (en este caso, el conteo)
    }

    public function emailExists($email): int
    {
        return $this->createQueryBuilder('u')
            ->select('COUNT(u.id)') // Selecciona la cuenta de las filas
            ->andWhere('u.email = :email')
            ->setParameter('email', $email)
            ->getQuery()
            ->getSingleScalarResult(); // Obtiene un solo resultado escalar (en este caso, el conteo)
    }
}
