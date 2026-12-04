<?php

namespace Tests\Feature;

use Tests\TestCase;

class LandingPageTest extends TestCase
{
    public function test_landing_page_displays_the_product_offer(): void
    {
        $response = $this->get('/');

        $response
            ->assertOk()
            ->assertSee('Sell in 30 languages by Friday')
            ->assertSee('Starter')
            ->assertSee('$19');
    }
}
