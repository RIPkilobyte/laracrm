<?php

namespace tests\Feature\Web;

use Tests\TestCase;

class WidgetTest extends TestCase
{
    /**
     * Страница виджета
     */
    public function test_widget_page_loads()
    {
        $response = $this->get('/widget');
        $response->assertStatus(200);
        $response->assertSee('Обратная связь');
        $response->assertSee('name="phone"', false);
    }
}
