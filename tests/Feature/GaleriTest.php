<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GaleriTest extends TestCase
{
    use RefreshDatabase;

    public function test_beranda_menampilkan_galeri_foto(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Galeri')
            ->assertSee('images/galeri/', false);
    }
}
