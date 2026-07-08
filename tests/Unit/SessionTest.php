<?php

namespace Tests\Unit;

use Library\Session;
use PHPUnit\Framework\TestCase;

class SessionTest extends TestCase
{
    private Session $session;

    protected function setUp(): void
    {
        $this->session = new Session();
    }

    public function test_set_and_get(): void
    {
        $this->session->set('key', 'value');
        $this->assertEquals('value', $this->session->get('key'));
    }

    public function test_get_with_default(): void
    {
        $this->assertEquals('default', $this->session->get('nonexistent', 'default'));
    }

    public function test_has(): void
    {
        $this->session->set('exists', 'yes');
        $this->assertTrue($this->session->has('exists'));
        $this->assertFalse($this->session->has('missing'));
    }

    public function test_remove(): void
    {
        $this->session->set('tmp', 'data');
        $this->session->remove('tmp');
        $this->assertFalse($this->session->has('tmp'));
    }

    public function test_flash(): void
    {
        $this->session->flash('message', 'Hello');
        $this->assertTrue($this->session->hasFlash('message'));
        $this->assertEquals('Hello', $this->session->flash('message'));
        $this->assertFalse($this->session->hasFlash('message'));
    }
}
