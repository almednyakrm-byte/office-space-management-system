<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\StreamInterface;
use PDO;
use PDOStatement;

class Testموظفين extends TestCase
{
    private MockObject $pdo;
    private MockObject $pdoStatement;

    protected function setUp(): void
    {
        $this->pdo = $this->createMock(PDO::class);
        $this->pdoStatement = $this->createMock(PDOStatement::class);
    }

    public function testGetAllموظفين(): void
    {
        $this->pdo
            ->method('query')
            ->with('SELECT * FROM موظفين')
            ->willReturn($this->pdoStatement);

        $this->pdoStatement
            ->method('fetchAll')
            ->willReturn([
                ['id' => 1, 'name' => 'John Doe'],
                ['id' => 2, 'name' => 'Jane Doe'],
            ]);

        $request = $this->createMock(ServerRequestInterface::class);
        $response = $this->createMock(ResponseInterface::class);
        $stream = $this->createMock(StreamInterface::class);

        $response
            ->method('getBody')
            ->willReturn($stream);

        $stream
            ->method('write')
            ->with(json_encode([
                ['id' => 1, 'name' => 'John Doe'],
                ['id' => 2, 'name' => 'Jane Doe'],
            ]));

        $controller = new موظفينController($this->pdo);
        $controller->getAll($request, $response);

        $this->assertEquals(200, $response->getStatusCode());
    }

    public function testGetموظفينById(): void
    {
        $this->pdo
            ->method('prepare')
            ->with('SELECT * FROM موظفين WHERE id = :id')
            ->willReturn($this->pdoStatement);

        $this->pdoStatement
            ->method('bindParam')
            ->with(':id', 1);

        $this->pdoStatement
            ->method('execute')
            ->willReturn(true);

        $this->pdoStatement
            ->method('fetch')
            ->willReturn(['id' => 1, 'name' => 'John Doe']);

        $request = $this->createMock(ServerRequestInterface::class);
        $request
            ->method('getAttribute')
            ->with('id')
            ->willReturn(1);

        $response = $this->createMock(ResponseInterface::class);
        $stream = $this->createMock(StreamInterface::class);

        $response
            ->method('getBody')
            ->willReturn($stream);

        $stream
            ->method('write')
            ->with(json_encode(['id' => 1, 'name' => 'John Doe']));

        $controller = new موظفينController($this->pdo);
        $controller->getById($request, $response);

        $this->assertEquals(200, $response->getStatusCode());
    }

    public function testCreateموظف(): void
    {
        $this->pdo
            ->method('prepare')
            ->with('INSERT INTO موظفين (name) VALUES (:name)')
            ->willReturn($this->pdoStatement);

        $this->pdoStatement
            ->method('bindParam')
            ->with(':name', 'John Doe');

        $this->pdoStatement
            ->method('execute')
            ->willReturn(true);

        $this->pdo
            ->method('lastInsertId')
            ->willReturn(1);

        $request = $this->createMock(ServerRequestInterface::class);
        $request
            ->method('getParsedBody')
            ->willReturn(['name' => 'John Doe']);

        $response = $this->createMock(ResponseInterface::class);
        $stream = $this->createMock(StreamInterface::class);

        $response
            ->method('getBody')
            ->willReturn($stream);

        $stream
            ->method('write')
            ->with(json_encode(['id' => 1, 'name' => 'John Doe']));

        $controller = new موظفينController($this->pdo);
        $controller->create($request, $response);

        $this->assertEquals(201, $response->getStatusCode());
    }

    public function testUpdateموظف(): void
    {
        $this->pdo
            ->method('prepare')
            ->with('UPDATE موظفين SET name = :name WHERE id = :id')
            ->willReturn($this->pdoStatement);

        $this->pdoStatement
            ->method('bindParam')
            ->with(':id', 1);

        $this->pdoStatement
            ->method('bindParam')
            ->with(':name', 'Jane Doe');

        $this->pdoStatement
            ->method('execute')
            ->willReturn(true);

        $request = $this->createMock(ServerRequestInterface::class);
        $request
            ->method('getAttribute')
            ->with('id')
            ->willReturn(1);

        $request
            ->method('getParsedBody')
            ->willReturn(['name' => 'Jane Doe']);

        $response = $this->createMock(ResponseInterface::class);
        $stream = $this->createMock(StreamInterface::class);

        $response
            ->method('getBody')
            ->willReturn($stream);

        $stream
            ->method('write')
            ->with(json_encode(['id' => 1, 'name' => 'Jane Doe']));

        $controller = new موظفينController($this->pdo);
        $controller->update($request, $response);

        $this->assertEquals(200, $response->getStatusCode());
    }

    public function testDeleteموظف(): void
    {
        $this->pdo
            ->method('prepare')
            ->with('DELETE FROM موظفين WHERE id = :id')
            ->willReturn($this->pdoStatement);

        $this->pdoStatement
            ->method('bindParam')
            ->with(':id', 1);

        $this->pdoStatement
            ->method('execute')
            ->willReturn(true);

        $request = $this->createMock(ServerRequestInterface::class);
        $request
            ->method('getAttribute')
            ->with('id')
            ->willReturn(1);

        $response = $this->createMock(ResponseInterface::class);

        $controller = new موظفينController($this->pdo);
        $controller->delete($request, $response);

        $this->assertEquals(204, $response->getStatusCode());
    }
}