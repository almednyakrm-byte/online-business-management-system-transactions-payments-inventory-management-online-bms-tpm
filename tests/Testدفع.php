<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\PaymentController;
use App\Repository\PaymentRepository;
use App\Entity\Payment;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\EntityNotFoundException;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use PHPUnit\Framework\MockObject\MockObject;

class Testدفع extends TestCase
{
    private $controller;
    private $repository;
    private $entityManager;

    protected function setUp(): void
    {
        $this->repository = $this->createMock(PaymentRepository::class);
        $this->entityManager = $this->createMock(EntityManagerInterface::class);
        $this->controller = new PaymentController($this->repository, $this->entityManager);
    }

    public function testGetPayments()
    {
        $payments = [
            new Payment(),
            new Payment(),
            new Payment(),
        ];

        $this->repository->expects($this->once())
            ->method('findAll')
            ->willReturn($payments);

        $response = $this->controller->getPayments();

        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals(json_encode($payments), $response->getContent());
    }

    public function testGetPayment()
    {
        $payment = new Payment();
        $payment->setId(1);

        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($payment);

        $response = $this->controller->getPayment(1);

        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals(json_encode($payment), $response->getContent());
    }

    public function testGetPaymentNotFound()
    {
        $this->expectException(NotFoundHttpException::class);

        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(null);

        $this->controller->getPayment(1);
    }

    public function testCreatePayment()
    {
        $payment = new Payment();
        $payment->setName('Test Payment');

        $this->repository->expects($this->once())
            ->method('save')
            ->with($payment)
            ->willReturn($payment);

        $response = $this->controller->createPayment($payment);

        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
        $this->assertEquals(json_encode($payment), $response->getContent());
    }

    public function testUpdatePayment()
    {
        $payment = new Payment();
        $payment->setId(1);
        $payment->setName('Updated Test Payment');

        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($payment);

        $this->repository->expects($this->once())
            ->method('save')
            ->with($payment)
            ->willReturn($payment);

        $response = $this->controller->updatePayment(1, $payment);

        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals(json_encode($payment), $response->getContent());
    }

    public function testUpdatePaymentNotFound()
    {
        $this->expectException(NotFoundHttpException::class);

        $payment = new Payment();
        $payment->setId(1);

        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(null);

        $this->controller->updatePayment(1, $payment);
    }

    public function testDeletePayment()
    {
        $payment = new Payment();
        $payment->setId(1);

        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($payment);

        $this->repository->expects($this->once())
            ->method('remove')
            ->with($payment);

        $response = $this->controller->deletePayment(1);

        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }

    public function testDeletePaymentNotFound()
    {
        $this->expectException(NotFoundHttpException::class);

        $payment = new Payment();
        $payment->setId(1);

        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(null);

        $this->controller->deletePayment(1);
    }
}