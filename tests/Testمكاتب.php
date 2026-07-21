<?php

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use PDO;
use PDOStatement;

class Testمكاتب extends TestCase
{
    private $pdo;
    private $stmt;

    protected function setUp(): void
    {
        $this->pdo = $this->createMock(PDO::class);
        $this->stmt = $this->createMock(PDOStatement::class);
    }

    public function testGetمكاتب()
    {
        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('SELECT * FROM مكتب')
            ->willReturn($this->stmt);

        $this->stmt->expects($this->once())
            ->method('execute')
            ->willReturn(true);

        $this->stmt->expects($this->once())
            ->method('fetchAll')
            ->willReturn([['id' => 1, 'name' => 'مكتب 1']]);

        $result = $this->getمكاتب($this->pdo);
        $this->assertEquals([['id' => 1, 'name' => 'مكتب 1']], $result);
    }

    public function testPostمكاتب()
    {
        $data = ['name' => 'مكتب 2'];

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('INSERT INTO مكتب (name) VALUES (:name)')
            ->willReturn($this->stmt);

        $this->stmt->expects($this->once())
            ->method('bindParam')
            ->with(':name', $data['name']);

        $this->stmt->expects($this->once())
            ->method('execute')
            ->willReturn(true);

        $this->pdo->expects($this->once())
            ->method('lastInsertId')
            ->willReturn(2);

        $result = $this->postمكاتب($this->pdo, $data);
        $this->assertEquals(2, $result);
    }

    public function testPutمكاتب()
    {
        $id = 1;
        $data = ['name' => 'مكتب 1 updated'];

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('UPDATE مكتب SET name = :name WHERE id = :id')
            ->willReturn($this->stmt);

        $this->stmt->expects($this->once())
            ->method('bindParam')
            ->with(':name', $data['name']);

        $this->stmt->expects($this->once())
            ->method('bindParam')
            ->with(':id', $id);

        $this->stmt->expects($this->once())
            ->method('execute')
            ->willReturn(true);

        $result = $this->putمكاتب($this->pdo, $id, $data);
        $this->assertEquals(true, $result);
    }

    public function testDeleteمكاتب()
    {
        $id = 1;

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('DELETE FROM مكتب WHERE id = :id')
            ->willReturn($this->stmt);

        $this->stmt->expects($this->once())
            ->method('bindParam')
            ->with(':id', $id);

        $this->stmt->expects($this->once())
            ->method('execute')
            ->willReturn(true);

        $result = $this->deleteمكاتب($this->pdo, $id);
        $this->assertEquals(true, $result);
    }

    private function getمكاتب(PDO $pdo)
    {
        $stmt = $pdo->prepare('SELECT * FROM مكتب');
        $stmt->execute();
        return $stmt->fetchAll();
    }

    private function postمكاتب(PDO $pdo, array $data)
    {
        $stmt = $pdo->prepare('INSERT INTO مكتب (name) VALUES (:name)');
        $stmt->bindParam(':name', $data['name']);
        $stmt->execute();
        return $pdo->lastInsertId();
    }

    private function putمكاتب(PDO $pdo, int $id, array $data)
    {
        $stmt = $pdo->prepare('UPDATE مكتب SET name = :name WHERE id = :id');
        $stmt->bindParam(':name', $data['name']);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }

    private function deleteمكاتب(PDO $pdo, int $id)
    {
        $stmt = $pdo->prepare('DELETE FROM مكتب WHERE id = :id');
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
}