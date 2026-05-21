<?php

namespace App\Repository;

use App\Entity\EmployeeTeacherDisciplinaryField;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<EmployeeTeacherDisciplinaryField>
 *
 * @method EmployeeTeacherDisciplinaryField|null find($id, $lockMode = null, $lockVersion = null)
 * @method EmployeeTeacherDisciplinaryField|null findOneBy(array $criteria, array $orderBy = null)
 * @method EmployeeTeacherDisciplinaryField[]    findAll()
 * @method EmployeeTeacherDisciplinaryField[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class EmployeeTeacherDisciplinaryFieldRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, EmployeeTeacherDisciplinaryField::class);
    }

    public function add(EmployeeTeacherDisciplinaryField $entity, bool $flush = false): void
    {
        $this->getEntityManager()->persist($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function remove(EmployeeTeacherDisciplinaryField $entity, bool $flush = false): void
    {
        $this->getEntityManager()->remove($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

//    /**
//     * @return EmployeeTeacherDisciplinaryField[] Returns an array of EmployeeTeacherDisciplinaryField objects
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

//    public function findOneBySomeField($value): ?EmployeeTeacherDisciplinaryField
//    {
//        return $this->createQueryBuilder('e')
//            ->andWhere('e.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
