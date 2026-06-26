<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\CustomersController;
use App\Repository\CustomersRepository;
use App\Service\CustomersService;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class TestCustomers extends TestCase
{
    private $customersController;
    private $customersRepository;
    private $customersService;
    private $pdoMock;

    protected function setUp(): void
    {
        $this->pdoMock = $this->createMock(\PDO::class);
        $this->customersRepository = $this->createMock(CustomersRepository::class);
        $this->customersService = $this->createMock(CustomersService::class);
        $this->customersController = new CustomersController($this->customersRepository, $this->customersService);
    }

    public function testGetCustomers()
    {
        $this->customersRepository->expects($this->once())
            ->method('getAllCustomers')
            ->willReturn([
                ['id' => 1, 'name' => 'John Doe'],
                ['id' => 2, 'name' => 'Jane Doe'],
            ]);

        $response = $this->customersController->getCustomers();
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals(['id' => 1, 'name' => 'John Doe'], $response->getContent()[0]);
        $this->assertEquals(['id' => 2, 'name' => 'Jane Doe'], $response->getContent()[1]);
    }

    public function testCreateCustomer()
    {
        $customer = ['name' => 'John Doe', 'email' => 'john@example.com'];
        $this->customersService->expects($this->once())
            ->method('createCustomer')
            ->with($customer)
            ->willReturn(['id' => 1, 'name' => 'John Doe']);

        $request = new Request([], [], [], [], [], json_encode($customer));
        $response = $this->customersController->createCustomer($request);
        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
        $this->assertEquals(['id' => 1, 'name' => 'John Doe'], $response->getContent());
    }

    public function testUpdateCustomer()
    {
        $customer = ['id' => 1, 'name' => 'John Doe', 'email' => 'john@example.com'];
        $this->customersService->expects($this->once())
            ->method('updateCustomer')
            ->with($customer)
            ->willReturn(['id' => 1, 'name' => 'John Doe', 'email' => 'john@example.com']);

        $request = new Request([], [], [], [], [], json_encode($customer));
        $response = $this->customersController->updateCustomer($request, 1);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals(['id' => 1, 'name' => 'John Doe', 'email' => 'john@example.com'], $response->getContent());
    }

    public function testDeleteCustomer()
    {
        $this->customersService->expects($this->once())
            ->method('deleteCustomer')
            ->with(1)
            ->willReturn(true);

        $response = $this->customersController->deleteCustomer(1);
        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }
}


This test file covers the following scenarios:

- `testGetCustomers`: Tests the GET request to retrieve all customers.
- `testCreateCustomer`: Tests the POST request to create a new customer.
- `testUpdateCustomer`: Tests the PUT request to update an existing customer.
- `testDeleteCustomer`: Tests the DELETE request to delete a customer.

Each test method uses PHPUnit's mocking capabilities to simulate the behavior of the `CustomersRepository` and `CustomersService` classes. The `CustomersController` instance is created with these mock objects, allowing the test to focus on the controller's behavior without actually interacting with the database.