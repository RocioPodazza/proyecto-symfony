<?php

namespace App\Repository;

use App\Entity\Post;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Post>
 */
class PostRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Post::class);
    }

    public function findAllPosts() {
        return $this->getEntityManager()->createQuery(
            'SELECT post.type, post.id, post.title, post.description, post.file, post.creation_date, post.url, user.id AS user_id, user.email AS user_username
            FROM App\Entity\post post JOIN post.user user ORDER BY post.id DESC')->getResult();
    }

    public function findByTitle(string $busqueda): array
    {
        return $this->createQueryBuilder('post')
            ->select('post.type, post.id, post.title, post.description, post.file, post.creation_date, post.url, user.id AS user_id, user.email AS user_username')
            ->join('post.user', 'user')
            ->where('LOWER(post.title) LIKE LOWER(:busqueda)')
            ->setParameter('busqueda', '%' . $busqueda . '%')
            ->orderBy('post.creation_date', 'DESC')
            ->getQuery()
            ->getResult();
    }
            
//    /**
//     * @return Post[] Returns an array of Post objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('p')
//            ->andWhere('p.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('p.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?Post
//    {
//        return $this->createQueryBuilder('p')
//            ->andWhere('p.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}