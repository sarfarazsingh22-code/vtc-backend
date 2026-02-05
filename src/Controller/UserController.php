<?php

namespace App\Controller;

use App\Service\UserService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/api/users')]
class UserController extends AbstractController
{
    public function __construct(
        private UserService $userService
    ) {}

    #[Route('/register', methods: ['POST'])]
    public function register(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        if (!isset($data['email']) || !isset($data['password'])) {
            return $this->json(['error' => 'Email and password are required'], 400);
        }

        try {
            $user = $this->userService->register($data['email'], $data['password']);

            return $this->json([
                'message' => 'User registered successfully. Please confirm your account.',
                'user' => [
                    'id' => $user->getId(),
                    'email' => $user->getEmail(),
                    'confirmed' => $user->isConfirmed()
                ],
                'confirmToken' => $user->getConfirmToken()
            ], 201);
        } catch (\RuntimeException $e) {
            return $this->json(['error' => $e->getMessage()], 400);
        }
    }

    #[Route('/confirm', methods: ['GET'])]
    public function confirm(Request $request): JsonResponse
    {
        $token = $request->query->get('token');

        if (!$token) {
            return $this->json(['error' => 'Token is required'], 400);
        }

        try {
            $user = $this->userService->confirmAccount($token);

            return $this->json([
                'message' => 'Account confirmed successfully',
                'user' => [
                    'id' => $user->getId(),
                    'email' => $user->getEmail(),
                    'confirmed' => $user->isConfirmed()
                ]
            ]);
        } catch (\RuntimeException $e) {
            return $this->json(['error' => $e->getMessage()], 400);
        }
    }

    #[Route('/confirm-page', methods: ['GET'])]
    public function confirmPage(Request $request)
    {
        $token = $request->query->get('token');

        if (!$token) {
            return $this->json(['error' => 'Token is required'], 400);
        }

        $user = $this->userService->getUserByToken($token);

        if (!$user) {
            return $this->json(['error' => 'Invalid token'], 400);
        }

        return $this->render('confirm.html.twig', [
            'token' => $token,
            'email' => $user->getEmail()
        ]);
    }

    #[Route('/login', methods: ['POST'])]
    public function login(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        if (!isset($data['email']) || !isset($data['password'])) {
            return $this->json(['error' => 'Email and password are required'], 400);
        }

        try {
            $user = $this->userService->authenticate($data['email'], $data['password']);

            if (!$user) {
                return $this->json(['error' => 'Invalid credentials'], 401);
            }

            return $this->json([
                'message' => 'Login successful',
                'user' => [
                    'id' => $user->getId(),
                    'email' => $user->getEmail(),
                    'confirmed' => $user->isConfirmed()
                ]
            ]);
        } catch (\RuntimeException $e) {
            return $this->json(['error' => $e->getMessage()], 400);
        }
    }
}
