<?php

namespace App\Repository;

use App\Entity\PersonPropertiesCatalog;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<PersonPropertiesCatalog>
 *
 * @method PersonPropertiesCatalog|null find($id, $lockMode = null, $lockVersion = null)
 * @method PersonPropertiesCatalog|null findOneBy(array $criteria, array $orderBy = null)
 * @method PersonPropertiesCatalog[]    findAll()
 * @method PersonPropertiesCatalog[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class PersonPropertiesCatalogRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, PersonPropertiesCatalog::class);
    }

    public function add(PersonPropertiesCatalog $entity, bool $flush = false): void
    {
        $this->getEntityManager()->persist($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function remove(PersonPropertiesCatalog $entity, bool $flush = false): void
    {
        $this->getEntityManager()->remove($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

//    /**
//     * @return PersonPropertiesCatalog[] Returns an array of PersonPropertiesCatalog objects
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

//    public function findOneBySomeField($value): ?PersonPropertiesCatalog
//    {
//        return $this->createQueryBuilder('p')
//            ->andWhere('p.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
