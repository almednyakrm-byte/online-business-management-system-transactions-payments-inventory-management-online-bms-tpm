<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\JsonResponse;
use App\Controller\StockController;
use App\Repository\StockRepository;
use App\Entity\Stock;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Query\ResultSetMapping;
use Doctrine\ORM\Query\QueryException;
use Doctrine\ORM\Tools\Pagination\Paginator;

class Testإدارةالمخزون extends TestCase
{
    private $controller;
    private $repository;
    private $entityManager;
    private $pdo;

    protected function setUp(): void
    {
        $this->pdo = $this->createMock('PDO');
        $this->entityManager = $this->createMock(EntityManagerInterface::class);
        $this->repository = $this->createMock(StockRepository::class);
        $this->controller = new StockController($this->repository, $this->entityManager);

        $this->pdo->method('prepare')->willReturn($this->createMock('PDOStatement'));
        $this->entityManager->method('getRepository')->willReturn($this->repository);
        $this->repository->method('findAll')->willReturn([]);
        $this->repository->method('find')->willReturn(null);
        $this->repository->method('save')->willReturn(null);
        $this->repository->method('remove')->willReturn(null);
    }

    public function testGetAllStocks()
    {
        $request = new Request();
        $request->setMethod('GET');
        $response = $this->controller->getAllStocks($request);
        $this->assertInstanceOf(JsonResponse::class, $response);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testGetStockById()
    {
        $request = new Request();
        $request->setMethod('GET');
        $response = $this->controller->getStockById($request, 1);
        $this->assertInstanceOf(JsonResponse::class, $response);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testCreateStock()
    {
        $request = new Request();
        $request->setMethod('POST');
        $request->request->set('name', 'stock1');
        $request->request->set('quantity', 10);
        $response = $this->controller->createStock($request);
        $this->assertInstanceOf(JsonResponse::class, $response);
        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
    }

    public function testUpdateStock()
    {
        $request = new Request();
        $request->setMethod('PUT');
        $request->request->set('id', 1);
        $request->request->set('name', 'stock1');
        $request->request->set('quantity', 10);
        $response = $this->controller->updateStock($request, 1);
        $this->assertInstanceOf(JsonResponse::class, $response);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testDeleteStock()
    {
        $request = new Request();
        $request->setMethod('DELETE');
        $response = $this->controller->deleteStock($request, 1);
        $this->assertInstanceOf(JsonResponse::class, $response);
        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }
}


Note: This test file assumes that the `StockController` class has methods `getAllStocks`, `getStockById`, `createStock`, `updateStock`, and `deleteStock` which handle the CRUD operations. The `StockRepository` class is assumed to have methods `findAll`, `find`, `save`, and `remove` which interact with the database. The `EntityManager` class is assumed to have a method `getRepository` which returns the `StockRepository` instance.