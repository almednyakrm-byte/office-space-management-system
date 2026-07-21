<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use App\Controller\QamatsController;
use App\Repository\QamatsRepository;
use App\Entity\Qamats;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Doctrine\ORM\Query\QueryException;

class TestQamats extends TestCase
{
    private $controller;
    private $repository;
    private $pdoMock;

    protected function setUp(): void
    {
        $this->pdoMock = $this->createMock('PDO');
        $this->repository = $this->createMock(QamatsRepository::class);
        $this->controller = new QamatsController($this->repository);
    }

    public function testGetQamats()
    {
        $this->repository->expects($this->once())
            ->method('findAll')
            ->willReturn([new Qamats()]);

        $response = $this->controller->getQamats();
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testGetQamatsNotFound()
    {
        $this->repository->expects($this->once())
            ->method('findAll')
            ->willThrowException(new QueryException());

        $this->expectException(NotFoundHttpException::class);
        $this->controller->getQamats();
    }

    public function testPostQamats()
    {
        $qamats = new Qamats();
        $qamats->setName('Test Qamats');
        $this->repository->expects($this->once())
            ->method('save')
            ->with($qamats);

        $request = $this->createMock(Request::class);
        $request->expects($this->once())
            ->method('request')
            ->with('json')
            ->willReturn(json_encode($qamats));

        $response = $this->controller->postQamats($request);
        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
    }

    public function testPutQamats()
    {
        $qamats = new Qamats();
        $qamats->setId(1);
        $qamats->setName('Test Qamats');
        $this->repository->expects($this->once())
            ->method('update')
            ->with($qamats);

        $request = $this->createMock(Request::class);
        $request->expects($this->once())
            ->method('request')
            ->with('json')
            ->willReturn(json_encode($qamats));

        $response = $this->controller->putQamats($request, 1);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testDeleteQamats()
    {
        $this->repository->expects($this->once())
            ->method('delete')
            ->with(1);

        $response = $this->controller->deleteQamats(1);
        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }
}


Note: This is a basic example and you may need to adjust it according to your actual implementation. Also, you should replace `App\Controller\QamatsController`, `App\Repository\QamatsRepository`, and `App\Entity\Qamats` with the actual namespace and class names in your application.