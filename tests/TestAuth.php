<?php

namespace App\Tests\Unit\Service\Auth;

use App\Service\Auth\AuthService;
use App\Repository\UserRepository;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Component\HttpFoundation\Session\SessionInterface;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\EntityRepository;

class TestAuth extends TestCase
{
    private $authService;
    private $userRepository;
    private $session;
    private $entityManager;

    protected function setUp(): void
    {
        $this->userRepository = $this->createMock(UserRepository::class);
        $this->session = $this->createMock(SessionInterface::class);
        $this->entityManager = $this->createMock(EntityManagerInterface::class);
        $this->authService = new AuthService($this->userRepository, $this->session, $this->entityManager);
    }

    public function testLoginSuccess()
    {
        $username = 'testuser';
        $password = 'testpassword';

        $this->userRepository->expects($this->once())
            ->method('findOneByUsername')
            ->with($username)
            ->willReturn($this->createMock(\App\Entity\User::class));

        $this->entityManager->expects($this->once())
            ->method('getRepository')
            ->with(\App\Entity\User::class)
            ->willReturn($this->createMock(EntityRepository::class));

        $this->session->expects($this->once())
            ->method('set')
            ->with('username', $username);

        $this->authService->login($username, $password);

        $this->assertTrue($this->session->has('username'));
    }

    public function testLoginFailure()
    {
        $username = 'testuser';
        $password = 'testpassword';

        $this->userRepository->expects($this->once())
            ->method('findOneByUsername')
            ->with($username)
            ->willReturn(null);

        $this->authService->login($username, $password);

        $this->assertFalse($this->session->has('username'));
    }

    public function testRegisterSuccess()
    {
        $username = 'testuser';
        $password = 'testpassword';

        $this->userRepository->expects($this->once())
            ->method('findOneByUsername')
            ->with($username)
            ->willReturn(null);

        $this->entityManager->expects($this->once())
            ->method('persist')
            ->with($this->createMock(\App\Entity\User::class));

        $this->entityManager->expects($this->once())
            ->method('flush')
            ->willReturn(null);

        $this->authService->register($username, $password);

        $this->assertTrue($this->userRepository->findOneByUsername($username) !== null);
    }

    public function testRegisterFailure()
    {
        $username = 'testuser';
        $password = 'testpassword';

        $this->userRepository->expects($this->once())
            ->method('findOneByUsername')
            ->with($username)
            ->willReturn($this->createMock(\App\Entity\User::class));

        $this->authService->register($username, $password);

        $this->assertFalse($this->userRepository->findOneByUsername($username) === null);
    }
}


This test file covers the following scenarios:

- `testLoginSuccess`: Tests that the `login` method successfully logs in a user with the correct credentials.
- `testLoginFailure`: Tests that the `login` method fails to log in a user with incorrect credentials.
- `testRegisterSuccess`: Tests that the `register` method successfully registers a new user.
- `testRegisterFailure`: Tests that the `register` method fails to register a new user if the username already exists.

Note that this test file assumes that the `AuthService` class has methods `login` and `register`, and that the `UserRepository` class has a method `findOneByUsername`. You may need to adjust the test file to match the actual implementation of your classes.