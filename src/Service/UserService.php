<?php

namespace App\Service;

use App\Entity\User;
use App\Repository\UserRepository;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class UserService
{
    public function __construct(
        private UserRepository $userRepository,
        private UserPasswordHasherInterface $passwordHasher,
        private EmailService $emailService
    ) {}

    public function register(string $email, string $password): User
    {
        if ($this->userRepository->findByEmail($email)) {
            throw new \RuntimeException('User with this email already exists');
        }

        $user = new User();
        $user->setEmail($email);
        $user->setPassword($this->passwordHasher->hashPassword($user, $password));
        $user->setConfirmToken(bin2hex(random_bytes(32)));

        $this->userRepository->save($user, true);

        return $user;
    }

    public function confirmAccount(string $token): User
    {
        $user = $this->userRepository->findByConfirmToken($token);

        if (!$user) {
            throw new \RuntimeException('Invalid confirmation token');
        }

        if ($user->isConfirmed()) {
            throw new \RuntimeException('Account already confirmed');
        }

        $user->setConfirmed(true);
        $user->setConfirmToken(null);

        $this->userRepository->save($user, true);

        return $user;
    }

    public function getUserByToken(string $token): ?User
    {
        return $this->userRepository->findByConfirmToken($token);
    }

    public function authenticate(string $email, string $password): ?User
    {
        $user = $this->userRepository->findByEmail($email);

        if (!$user) {
            return null;
        }

        if (!$user->isConfirmed()) {
            throw new \RuntimeException('Account not confirmed');
        }

        if (!$this->passwordHasher->isPasswordValid($user, $password)) {
            return null;
        }

        return $user;
    }
}
