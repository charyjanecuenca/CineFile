<?php

namespace Tests\Feature;

use Tests\TestCase;

class AboutPageTest extends TestCase
{
    /**
     * Test if the about page returns a successful response.
     *
     * @return void
     */
    public function test_about_page_is_accessible()
    {
        $response = $this->get('/about');

        $response->assertStatus(200);
    }

    /**
     * Test if the new team members are visible on the about page.
     *
     * @return void
     */
    public function test_new_team_members_are_visible()
    {
        $response = $this->get('/about');

        $response->assertSee('Leah Bengal');
        $response->assertSee('Melody Alfonso');
        $response->assertSee('CharyJane Cuenca');
        $response->assertSee('Lead Developer');
        $response->assertSee('UI/UX Specialist');
        $response->assertSee('Database Administrator');
    }
}
