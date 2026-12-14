<?php

namespace Tests\Feature;

use Tests\TestCase;

class FrontendPagesTest extends TestCase
{
    public function test_laravel_root_is_an_api_status_response_not_a_frontend_page(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertJson([
                'service' => 'Javanese Bites API',
                'status' => 'ok',
            ]);
    }

    public function test_frontend_and_admin_pages_are_not_served_by_laravel(): void
    {
        foreach ([
            '/index.html',
            '/beranda.html',
            '/admin/login',
            '/user/login',
            '/dashboard',
            '/provinsi',
            '/resep',
        ] as $path) {
            $this->get($path)->assertNotFound();
        }
    }
}
