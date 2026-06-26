<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\DriversController;
use App\Repository\DriversRepository;
use App\Service\DriversService;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class TestDrivers extends TestCase
{
    private $driversController;
    private $driversRepository;
    private $driversService;
    private $pdo;

    protected function setUp(): void
    {
        $this->driversRepository = $this->createMock(DriversRepository::class);
        $this->driversService = $this->createMock(DriversService::class);
        $this->pdo = $this->createMock(\PDO::class);
        $this->driversController = new DriversController($this->driversRepository, $this->driversService, $this->pdo);
    }

    public function testGetDrivers()
    {
        $this->driversRepository->expects($this->once())
            ->method('findAll')
            ->willReturn([
                ['id' => 1, 'name' => 'John Doe'],
                ['id' => 2, 'name' => 'Jane Doe'],
            ]);

        $response = $this->driversController->getDrivers();

        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
        $this->assertJson($response->getContent());
    }

    public function testGetDriver()
    {
        $this->driversRepository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(['id' => 1, 'name' => 'John Doe']);

        $response = $this->driversController->getDriver(1);

        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
        $this->assertJson($response->getContent());
    }

    public function testGetDriverNotFound()
    {
        $this->expectException(NotFoundHttpException::class);

        $this->driversRepository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(null);

        $this->driversController->getDriver(1);
    }

    public function testCreateDriver()
    {
        $this->driversService->expects($this->once())
            ->method('create')
            ->with(['name' => 'John Doe'])
            ->willReturn(['id' => 1, 'name' => 'John Doe']);

        $request = new Request([], [], [], [], [], ['json' => ['name' => 'John Doe']]);
        $response = $this->driversController->createDriver($request);

        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
        $this->assertJson($response->getContent());
    }

    public function testUpdateDriver()
    {
        $this->driversRepository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(['id' => 1, 'name' => 'John Doe']);

        $this->driversService->expects($this->once())
            ->method('update')
            ->with(1, ['name' => 'Jane Doe'])
            ->willReturn(['id' => 1, 'name' => 'Jane Doe']);

        $request = new Request([], [], [], [], [], ['json' => ['name' => 'Jane Doe']]);
        $response = $this->driversController->updateDriver(1, $request);

        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
        $this->assertJson($response->getContent());
    }

    public function testUpdateDriverNotFound()
    {
        $this->expectException(NotFoundHttpException::class);

        $this->driversRepository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(null);

        $request = new Request([], [], [], [], [], ['json' => ['name' => 'Jane Doe']]);
        $this->driversController->updateDriver(1, $request);
    }

    public function testDeleteDriver()
    {
        $this->driversRepository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(['id' => 1, 'name' => 'John Doe']);

        $response = $this->driversController->deleteDriver(1);

        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }

    public function testDeleteDriverNotFound()
    {
        $this->expectException(NotFoundHttpException::class);

        $this->driversRepository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(null);

        $this->driversController->deleteDriver(1);
    }
}