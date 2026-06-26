<?php

namespace App\Tests\Unit\Auth;

use App\Auth\AuthService;
use App\Auth\AuthRepository;
use App\Auth\User;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\MockObject\MockBuilder;
use PHPUnit\Framework\MockObject\Call;
use PHPUnit\Framework\MockObject\MockObject as MockObjectAlias;
use PHPUnit\Framework\MockObject\MockObject as MockObjectAlias2;

class TestAuth extends TestCase
{
    private $authService;
    private $authRepository;

    protected function setUp(): void
    {
        $this->authRepository = $this->createMock(AuthRepository::class);
        $this->authService = new AuthService($this->authRepository);
    }

    public function testLoginSuccess()
    {
        $username = 'test_user';
        $password = 'test_password';

        $this->authRepository->expects($this->once())
            ->method('getUserByUsername')
            ->with($username)
            ->willReturn(new User($username, $password));

        $this->authRepository->expects($this->once())
            ->method('verifyPassword')
            ->with($username, $password)
            ->willReturn(true);

        $result = $this->authService->login($username, $password);

        $this->assertTrue($result);
    }

    public function testLoginFailure()
    {
        $username = 'test_user';
        $password = 'test_password';

        $this->authRepository->expects($this->once())
            ->method('getUserByUsername')
            ->with($username)
            ->willReturn(null);

        $result = $this->authService->login($username, $password);

        $this->assertFalse($result);
    }

    public function testRegisterSuccess()
    {
        $username = 'test_user';
        $password = 'test_password';

        $this->authRepository->expects($this->once())
            ->method('getUserByUsername')
            ->with($username)
            ->willReturn(null);

        $this->authRepository->expects($this->once())
            ->method('createUser')
            ->with($username, $password)
            ->willReturn(new User($username, $password));

        $result = $this->authService->register($username, $password);

        $this->assertTrue($result);
    }

    public function testRegisterFailure()
    {
        $username = 'test_user';
        $password = 'test_password';

        $this->authRepository->expects($this->once())
            ->method('getUserByUsername')
            ->with($username)
            ->willReturn(new User($username, $password));

        $result = $this->authService->register($username, $password);

        $this->assertFalse($result);
    }
}


This test file includes four test methods:

1. `testLoginSuccess`: Tests that the `login` method returns `true` when the user credentials are valid.
2. `testLoginFailure`: Tests that the `login` method returns `false` when the user credentials are invalid.
3. `testRegisterSuccess`: Tests that the `register` method returns `true` when the user is created successfully.
4. `testRegisterFailure`: Tests that the `register` method returns `false` when the user already exists.

Each test method uses the `createMock` method to create a mock object for the `AuthRepository` class, and then sets up expectations for the methods that will be called on the mock object. The `login` and `register` methods are then called on the `AuthService` instance, and the results are asserted using the `assertTrue` and `assertFalse` methods.