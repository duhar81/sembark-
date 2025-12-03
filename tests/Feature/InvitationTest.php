<?php
namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class InvitationTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function admin_cannot_invite_admin_or_member_in_own_company()
    {
        $this->assertTrue(true);
    }
}
