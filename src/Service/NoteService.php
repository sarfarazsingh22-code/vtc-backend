<?php

namespace App\Service;

use App\Entity\Note;
use App\Entity\User;
use App\Repository\NoteRepository;
use App\Repository\CategoryRepository;

class NoteService
{
    public function __construct(
        private NoteRepository $noteRepository,
        private CategoryRepository $categoryRepository
    ) {}

    public function createNote(
        User $user,
        string $title,
        string $content,
        ?string $categoryName = null,
        string $status = 'new'
    ): Note {
        $note = new Note();
        $note->setUser($user);
        $note->setTitle($title);
        $note->setContent($content);
        $note->setStatus($status);

        if ($categoryName) {
            $category = $this->categoryRepository->findByName($categoryName);
            if ($category) {
                $note->setCategory($category);
            }
        }

        $this->noteRepository->save($note, true);

        return $note;
    }

    public function updateNote(
        Note $note,
        ?string $title = null,
        ?string $content = null,
        ?string $categoryName = null,
        ?string $status = null
    ): Note {
        if ($title !== null) {
            $note->setTitle($title);
        }

        if ($content !== null) {
            $note->setContent($content);
        }

        if ($status !== null) {
            $note->setStatus($status);
        }

        if ($categoryName !== null) {
            $category = $this->categoryRepository->findByName($categoryName);
            $note->setCategory($category);
        }

        $note->setUpdatedAt(new \DateTimeImmutable());

        $this->noteRepository->save($note, true);

        return $note;
    }

    public function deleteNote(Note $note): void
    {
        $this->noteRepository->remove($note, true);
    }

    public function findUserNotes(
        User $user,
        ?string $search = null,
        ?string $status = null,
        ?int $categoryId = null
    ): array {
        return $this->noteRepository->findByUserWithFilters($user, $search, $status, $categoryId);
    }
}
