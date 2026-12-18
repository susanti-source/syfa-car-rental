<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_homepage_shows_rental_information_and_the_inventory_empty_state(): void
    {
        $response = $this->get('/');

        $response
            ->assertOk()
            ->assertSee('Temukan Mobil Terbaik untuk')
            ->assertSee('Pilihan Mobil Kami')
            ->assertSee('Bagaimana Cara Menyewa Mobil?')
            ->assertSee('Mengapa Memilih Syfa Rental Mobil?')
            ->assertSee('images/syfa-rental-hero-transparent.png');
    }

    public function test_available_login_and_unavailable_booking_and_whatsapp_details_are_shown(): void
    {
        $response = $this->get('/');

        $response
            ->assertOk()
            ->assertSee('Login')
            ->assertSee('Pemesanan online belum tersedia.')
            ->assertSee('Nomor telepon dan WhatsApp resmi belum dicantumkan.');
    }
}
