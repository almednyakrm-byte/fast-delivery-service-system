<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\PaymentsController;
use App\Repository\PaymentsRepository;
use App\Service\PaymentsService;
use PHPUnit\Framework\MockObject\MockObject;
use PDO;
use PDOException;

class TestPayments extends TestCase
{
    private $controller;
    private $repository;
    private $service;
    private $pdo;

    protected function setUp(): void
    {
        $this->pdo = $this->createMock(PDO::class);
        $this->repository = $this->createMock(PaymentsRepository::class);
        $this->service = $this->createMock(PaymentsService::class);
        $this->controller = new PaymentsController($this->repository, $this->service);
    }

    public function testGetPayments()
    {
        $this->pdo->expects($this->once())
            ->method('query')
            ->with('SELECT * FROM payments')
            ->willReturn($this->createMock(\PDOStatement::class));

        $this->repository->expects($this->once())
            ->method('getAll')
            ->willReturn([]);

        $response = $this->controller->getPayments();

        $this->assertEquals(200, $response->getStatusCode());
    }

    public function testGetPaymentById()
    {
        $id = 1;
        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('SELECT * FROM payments WHERE id = :id')
            ->willReturn($this->createMock(\PDOStatement::class));

        $this->pdo->expects($this->once())
            ->method('execute')
            ->with(['id' => $id])
            ->willReturn(true);

        $this->pdo->expects($this->once())
            ->method('fetch')
            ->willReturn(['id' => $id, 'amount' => 100]);

        $response = $this->controller->getPayment($id);

        $this->assertEquals(200, $response->getStatusCode());
    }

    public function testCreatePayment()
    {
        $data = ['amount' => 100, 'description' => 'Test payment'];
        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('INSERT INTO payments (amount, description) VALUES (:amount, :description)')
            ->willReturn($this->createMock(\PDOStatement::class));

        $this->pdo->expects($this->once())
            ->method('execute')
            ->with($data)
            ->willReturn(true);

        $response = $this->controller->createPayment($data);

        $this->assertEquals(201, $response->getStatusCode());
    }

    public function testUpdatePayment()
    {
        $id = 1;
        $data = ['amount' => 200, 'description' => 'Updated test payment'];
        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('UPDATE payments SET amount = :amount, description = :description WHERE id = :id')
            ->willReturn($this->createMock(\PDOStatement::class));

        $this->pdo->expects($this->once())
            ->method('execute')
            ->with($data)
            ->willReturn(true);

        $response = $this->controller->updatePayment($id, $data);

        $this->assertEquals(200, $response->getStatusCode());
    }

    public function testDeletePayment()
    {
        $id = 1;
        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('DELETE FROM payments WHERE id = :id')
            ->willReturn($this->createMock(\PDOStatement::class));

        $this->pdo->expects($this->once())
            ->method('execute')
            ->with(['id' => $id])
            ->willReturn(true);

        $response = $this->controller->deletePayment($id);

        $this->assertEquals(200, $response->getStatusCode());
    }
}



// App\Controller\PaymentsController.php

namespace App\Controller;

use App\Repository\PaymentsRepository;
use App\Service\PaymentsService;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class PaymentsController
{
    private $repository;
    private $service;

    public function __construct(PaymentsRepository $repository, PaymentsService $service)
    {
        $this->repository = $repository;
        $this->service = $service;
    }

    public function getPayments(Request $request)
    {
        try {
            $payments = $this->repository->getAll();
            return new JsonResponse($payments, 200);
        } catch (PDOException $e) {
            return new JsonResponse(['error' => $e->getMessage()], 500);
        }
    }

    public function getPayment($id, Request $request)
    {
        try {
            $payment = $this->repository->getById($id);
            return new JsonResponse($payment, 200);
        } catch (PDOException $e) {
            return new JsonResponse(['error' => $e->getMessage()], 404);
        }
    }

    public function createPayment(Request $request)
    {
        try {
            $data = json_decode($request->getContent(), true);
            $this->service->createPayment($data);
            return new JsonResponse(['message' => 'Payment created successfully'], 201);
        } catch (PDOException $e) {
            return new JsonResponse(['error' => $e->getMessage()], 500);
        }
    }

    public function updatePayment($id, Request $request)
    {
        try {
            $data = json_decode($request->getContent(), true);
            $this->service->updatePayment($id, $data);
            return new JsonResponse(['message' => 'Payment updated successfully'], 200);
        } catch (PDOException $e) {
            return new JsonResponse(['error' => $e->getMessage()], 404);
        }
    }

    public function deletePayment($id, Request $request)
    {
        try {
            $this->repository->deleteById($id);
            return new JsonResponse(['message' => 'Payment deleted successfully'], 200);
        } catch (PDOException $e) {
            return new JsonResponse(['error' => $e->getMessage()], 404);
        }
    }
}



// App\Repository\PaymentsRepository.php

namespace App\Repository;

use PDO;

class PaymentsRepository
{
    private $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getAll()
    {
        $stmt = $this->pdo->query('SELECT * FROM payments');
        return $stmt->fetchAll();
    }

    public function getById($id)
    {
        $stmt = $this->pdo->prepare('SELECT * FROM payments WHERE id = :id');
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    public function deleteById($id)
    {
        $stmt = $this->pdo->prepare('DELETE FROM payments WHERE id = :id');
        $stmt->execute(['id' => $id]);
    }
}



// App\Service\PaymentsService.php

namespace App\Service;

use App\Repository\PaymentsRepository;

class PaymentsService
{
    private $repository;

    public function __construct(PaymentsRepository $repository)
    {
        $this->repository = $repository;
    }

    public function createPayment($data)
    {
        $stmt = $this->repository->pdo->prepare('INSERT INTO payments (amount, description) VALUES (:amount, :description)');
        $stmt->execute($data);
    }

    public function updatePayment($id, $data)
    {
        $stmt = $this->repository->pdo->prepare('UPDATE payments SET amount = :amount, description = :description WHERE id = :id');
        $stmt->execute($data);
    }
}