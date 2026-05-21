<?php

namespace App\Repository;

use App\Entity\EmployeeTeacherSwapCommentary;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<EmployeeTeacherSwapCommentary>
 *
 * @method EmployeeTeacherSwapCommentary|null find($id, $lockMode = null, $lockVersion = null)
 * @method EmployeeTeacherSwapCommentary|null findOneBy(array $criteria, array $orderBy = null)
 * @method EmployeeTeacherSwapCommentary[]    findAll()
 * @method EmployeeTeacherSwapCommentary[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class EmployeeTeacherSwapCommentaryRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, EmployeeTeacherSwapCommentary::class);
    }

    public function add(EmployeeTeacherSwapCommentary $entity, bool $flush = false): void
    {
        $this->getEntityManager()->persist($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function remove(EmployeeTeacherSwapCommentary $entity, bool $flush = false): void
    {
        $this->getEntityManager()->remove($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

//    /**
//     * @return EmployeeTeacherSwapCommentary[] Returns an array of EmployeeTeacherSwapCommentary objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('e')
//            ->andWhere('e.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('e.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?EmployeeTeacherSwapCommentary
//    {
//        return $this->createQueryBuilder('e')
//            ->andWhere('e.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
