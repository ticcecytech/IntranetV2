<?php

namespace App\Repository;

use App\Entity\Newspaper;
use DateTime;
use DateTimeZone;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Exception;

/**
 * @extends ServiceEntityRepository<Newspaper>
 *
 * @method Newspaper|null find($id, $lockMode = null, $lockVersion = null)
 * @method Newspaper|null findOneBy(array $criteria, array $orderBy = null)
 * @method Newspaper[]    findAll()
 * @method Newspaper[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class NewspaperRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Newspaper::class);
    }

    public function add(Newspaper $entity, bool $flush = false): void
    {
        $this->getEntityManager()->persist($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function remove(Newspaper $entity, bool $flush = false): void
    {
        $this->getEntityManager()->remove($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function getAll()
    {
        return $this->getEntityManager()
            ->createQuery(
                'SELECT n FROM App\Entity\Newspaper n'
            )
            ->getResult();
    }

    /**
     * @return Newspaper[] Returns an array of Newspaper objects
     * @throws Exception
     */
    public function findAllByDate(): array
    {
        $currentDate = new DateTime("now", new DateTimeZone("America/Chihuahua"));

        return $this->createQueryBuilder('n')
            ->where('n.Expiration = true')
            ->andWhere('n.ExpirationStartDate <= :start_date')
            ->andWhere('n.ExpirationEndDate >= :end_date')
            ->andWhere('n.Active = true')
            ->setParameter('start_date', $currentDate)
            ->setParameter('end_date', $currentDate)
            ->orderBy('n.RegisterDate', 'ASC')
            ->getQuery()
            ->getResult();
    }

//    /**
//     * @return Newspaper[] Returns an array of Newspaper objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('n')
//            ->andWhere('n.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('n.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?Newspaper
//    {
//        return $this->createQueryBuilder('n')
//            ->andWhere('n.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
