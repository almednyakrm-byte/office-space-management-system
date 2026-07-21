<?php

namespace App\Tests;

use App\Auth;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use Psr\Log\LoggerInterface;
use Symfony\Component\HttpFoundation\Session\Session;

class TestAuth extends TestCase
{
    private $auth;
    private $session;
    private $logger;

    protected function setUp(): void
    {
        $this->session = $this->createMock(Session::class);
        $this->logger = $this->createMock(LoggerInterface::class);
        $this->auth = new Auth($this->session, $this->logger);
    }

    public function testLoginSuccess()
    {
        $username = 'testuser';
        $password = 'testpassword';

        $this->session->expects($this->once())
            ->method('set')
            ->with('username', $username);

        $this->logger->expects($this->once())
            ->method('info')
            ->with("User $username logged in successfully");

        $result = $this->auth->login($username, $password);

        $this->assertTrue($result);
        $this->assertEquals($username, $this->session->get('username'));
    }

    public function testLoginFailure()
    {
        $username = 'testuser';
        $password = 'wrongpassword';

        $this->session->expects($this->never())
            ->method('set');

        $this->logger->expects($this->once())
            ->method('warning')
            ->with("Login failed for user $username");

        $result = $this->auth->login($username, $password);

        $this->assertFalse($result);
    }

    public function testRegisterSuccess()
    {
        $username = 'newuser';
        $password = 'newpassword';

        $this->session->expects($this->once())
            ->method('set')
            ->with('username', $username);

        $this->logger->expects($this->once())
            ->method('info')
            ->with("User $username registered successfully");

        $result = $this->auth->register($username, $password);

        $this->assertTrue($result);
        $this->assertEquals($username, $this->session->get('username'));
    }

    public function testRegisterFailure()
    {
        $username = 'existinguser';
        $password = 'newpassword';

        $this->session->expects($this->never())
            ->method('set');

        $this->logger->expects($this->once())
            ->method('warning')
            ->with("Registration failed for user $username");

        $result = $this->auth->register($username, $password);

        $this->assertFalse($result);
    }
}