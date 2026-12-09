<?php

namespace App\Repository;

use App\Entity\Interaction;
use App\Entity\User;
use App\Entity\Post;
use App\Enum\TipoInteraccion;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Interaction>
 */
class InteractionRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Interaction::class);
    }


    public function findUserReaction(User $user, Post $post): ?Interaction
    {
        return $this->createQueryBuilder('i')
            ->andWhere('i.user = :user')
            ->andWhere('i.post = :post')
            ->andWhere('i.type IN (:types)')
            ->setParameter('user', $user)
            ->setParameter('post', $post)
            ->setParameter('types', [TipoInteraccion::LIKE, TipoInteraccion::DISLIKE])
            ->getQuery()
            ->getOneOrNullResult();
    }

    
//    /**
//     * @return Interaction[] Returns an array of Interaction objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('i')
//            ->andWhere('i.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('i.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?Interaction
//    {
//        return $this->createQueryBuilder('i')
//            ->andWhere('i.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
