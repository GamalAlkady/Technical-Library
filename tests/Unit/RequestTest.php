<?php

namespace Tests\Unit;

use Library\Request;
use PHPUnit\Framework\TestCase;

class RequestTest extends TestCase
{
    public function test_method_defaults_to_get(): void
    {
        $_SERVER['REQUEST_METHOD'] = 'GET';
        $_SERVER['REQUEST_URI'] = '/test';
        $request = new Request();
        $this->assertEquals('GET', $request->method());
    }

    public function test_input_returns_default(): void
    {
        $_SERVER['REQUEST_METHOD'] = 'POST';
        $_SERVER['REQUEST_URI'] = '/test';
        $_POST = [];
        $request = new Request();
        $this->assertNull($request->input('missing'));
        $this->assertEquals('fallback', $request->input('missing', 'fallback'));
    }

    public function test_uri_normalization(): void
    {
        $_SERVER['REQUEST_METHOD'] = 'GET';
        $_SERVER['REQUEST_URI'] = '/books/';
        $request = new Request();
        $this->assertEquals('/books', $request->uri());
    }

    public function test_is_get_and_is_post(): void
    {
        $_SERVER['REQUEST_METHOD'] = 'GET';
        $_SERVER['REQUEST_URI'] = '/';
        $request = new Request();
        $this->assertTrue($request->isGet());
        $this->assertFalse($request->isPost());

        $_SERVER['REQUEST_METHOD'] = 'POST';
        $request2 = new Request();
        $this->assertTrue($request2->isPost());
        $this->assertFalse($request2->isGet());
    }

    public function test_query_parameter(): void
    {
        $_SERVER['REQUEST_METHOD'] = 'GET';
        $_SERVER['REQUEST_URI'] = '/books?category=1';
        $_GET = ['category' => '1'];
        $request = new Request();
        $this->assertEquals('1', $request->query('category'));
        $this->assertNull($request->query('missing'));
    }
}
