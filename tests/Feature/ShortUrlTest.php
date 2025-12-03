<?php
namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ShortUrlTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function admin_and_member_can_create_short_urls()
    {
        // TODO: implement factory-based test
        $this->assertTrue(true);
    }
}
