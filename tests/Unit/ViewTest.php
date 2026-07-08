<?php

namespace Tests\Unit;

use Library\Session;
use Library\View;
use PHPUnit\Framework\TestCase;

class ViewTest extends TestCase
{
    private View $view;

    protected function setUp(): void
    {
        $session = new Session();
        $this->view = new View($session);
    }

    public function test_escape_html(): void
    {
        $this->assertEquals('&lt;script&gt;alert(&#039;xss&#039;)&lt;/script&gt;',
            $this->view->escape("<script>alert('xss')</script>"));
    }

    public function test_escape_plain_text(): void
    {
        $this->assertEquals('Hello World', $this->view->escape('Hello World'));
    }

    public function test_escape_ampersand(): void
    {
        $this->assertEquals('AT&amp;T', $this->view->escape('AT&T'));
    }
}
