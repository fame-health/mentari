<?php

namespace Tests\Feature;

use Tests\TestCase;

class PrivacyPageTest extends TestCase
{
    public function test_privacy_page_is_publicly_accessible(): void
    {
        $this->get('/privacy')
            ->assertOk()
            ->assertSee('Kebijakan Privasi')
            ->assertSee('DASS-21')
            ->assertSee('penghapusan akun');
    }
}
