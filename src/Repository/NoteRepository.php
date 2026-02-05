<?php

namespace App\Repository;

use App\Entity\Note;
use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class NoteRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Note::class);
    }

    public function save(Note $note, bool $flush = false): void
    {
        $this->getEntityManager()->persist($note);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function remove(Note $note, bool $flush = false): void
    {
        $this->getEntityManager()->remove($note);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function findByUserWithFilters(
        User $user,
        ?string $search = null,
        ?string $status = null,
        ?int $categoryId = null
    ): array {
        $qb = $this->createQueryBuilder('n')
            ->andWhere('n.user = :user')
            ->setParameter('user', $user)
            ->orderBy('n.createdAt', 'DESC');

        if ($search) {
            $qb->andWhere('n.title LIKE :search OR n.content LIKE :search')
                ->setParameter('search', '%' . $search . '%');
        }

        if ($status) {
            $qb->andWhere('n.status = :status')
                ->setParameter('status', $status);
        }

        if ($categoryId) {
            $qb->andWhere('n.category = :categoryId')
                ->setParameter('categoryId', $categoryId);
        }

        return $qb->getQuery()->getResult();
    }
}
