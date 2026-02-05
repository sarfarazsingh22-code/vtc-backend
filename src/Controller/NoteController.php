<?php

namespace App\Controller;

use App\Repository\NoteRepository;
use App\Repository\UserRepository;
use App\Service\NoteService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/api/notes')]
class NoteController extends AbstractController
{
    public function __construct(
        private NoteService $noteService,
        private UserRepository $userRepository,
        private NoteRepository $noteRepository
    ) {}

    #[Route('', methods: ['POST'])]
    public function create(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        if (!isset($data['userId']) || !isset($data['title']) || !isset($data['content'])) {
            return $this->json(['error' => 'userId, title and content are required'], 400);
        }

        $user = $this->userRepository->find($data['userId']);
        if (!$user) {
            return $this->json(['error' => 'User not found'], 404);
        }

        $note = $this->noteService->createNote(
            $user,
            $data['title'],
            $data['content'],
            $data['category'] ?? null,
            $data['status'] ?? 'new'
        );

        return $this->json([
            'message' => 'Note created successfully',
            'note' => $this->formatNote($note)
        ], 201);
    }

    #[Route('', methods: ['GET'])]
    public function list(Request $request): JsonResponse
    {
        $userId = $request->query->get('userId');
        
        if (!$userId) {
            return $this->json(['error' => 'userId is required'], 400);
        }

        $user = $this->userRepository->find($userId);
        if (!$user) {
            return $this->json(['error' => 'User not found'], 404);
        }

        $search = $request->query->get('search');
        $status = $request->query->get('status');
        $categoryId = $request->query->get('categoryId');

        $notes = $this->noteService->findUserNotes($user, $search, $status, $categoryId);

        return $this->json([
            'notes' => array_map(fn($note) => $this->formatNote($note), $notes)
        ]);
    }

    #[Route('/{id}', methods: ['GET'])]
    public function show(int $id): JsonResponse
    {
        $note = $this->noteRepository->find($id);

        if (!$note) {
            return $this->json(['error' => 'Note not found'], 404);
        }

        return $this->json([
            'note' => $this->formatNote($note)
        ]);
    }

    #[Route('/{id}', methods: ['PUT'])]
    public function update(int $id, Request $request): JsonResponse
    {
        $note = $this->noteRepository->find($id);

        if (!$note) {
            return $this->json(['error' => 'Note not found'], 404);
        }

        $data = json_decode($request->getContent(), true);

        $this->noteService->updateNote(
            $note,
            $data['title'] ?? null,
            $data['content'] ?? null,
            $data['category'] ?? null,
            $data['status'] ?? null
        );

        return $this->json([
            'message' => 'Note updated successfully',
            'note' => $this->formatNote($note)
        ]);
    }

    #[Route('/{id}', methods: ['DELETE'])]
    public function delete(int $id): JsonResponse
    {
        $note = $this->noteRepository->find($id);

        if (!$note) {
            return $this->json(['error' => 'Note not found'], 404);
        }

        $this->noteService->deleteNote($note);

        return $this->json([
            'message' => 'Note deleted successfully'
        ]);
    }

    private function formatNote($note): array
    {
        return [
            'id' => $note->getId(),
            'title' => $note->getTitle(),
            'content' => $note->getContent(),
            'status' => $note->getStatus(),
            'category' => $note->getCategory() ? [
                'id' => $note->getCategory()->getId(),
                'name' => $note->getCategory()->getName()
            ] : null,
            'createdAt' => $note->getCreatedAt()->format('Y-m-d H:i:s'),
            'updatedAt' => $note->getUpdatedAt()->format('Y-m-d H:i:s')
        ];
    }
}
