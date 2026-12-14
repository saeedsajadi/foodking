<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\ThemeSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ThemeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    protected function admin(): User
    {
        return User::factory()->create([
            'role' => UserRole::SuperAdmin,
            'is_active' => true,
            'must_change_password' => false,
        ]);
    }

    public function test_appearance_page_is_restricted_to_super_admins(): void
    {
        $editor = User::factory()->create([
            'role' => UserRole::Editor,
            'is_active' => true,
            'must_change_password' => false,
        ]);

        $this->get(route('admin.theme.edit'))->assertRedirect(route('admin.login'));
        $this->actingAs($editor)->get(route('admin.theme.edit'))->assertForbidden();
        $this->actingAs($this->admin())->get(route('admin.theme.edit'))->assertOk();
    }

    public function test_admin_can_override_global_and_section_colors(): void
    {
        $response = $this->actingAs($this->admin())->put(route('admin.theme.update'), [
            'colors' => [
                'gold' => '#112233',
                'not-a-token' => '#ffffff',
            ],
            'sections' => [
                'hero' => [
                    'ink' => '#445566',
                    'not-a-token' => '#ffffff',
                ],
                'unknown-section' => [
                    'ink' => '#000000',
                ],
            ],
        ]);

        $response->assertRedirect();
        $response->assertSessionHasNoErrors();

        $theme = ThemeSetting::current();
        $this->assertSame('#112233', $theme->colors['gold']);
        $this->assertArrayNotHasKey('not-a-token', $theme->colors);
        $this->assertSame('#445566', $theme->sections['hero']['ink']);
        $this->assertArrayNotHasKey('unknown-section', $theme->sections);

        $home = $this->get('/')->assertOk();
        $home->assertSee(':root:root{--color-gold:#112233}', false);
        $home->assertSee('[data-section="hero"]{--color-ink:#445566}', false);
        $home->assertSee('data-section="hero"', false);
        $home->assertSee('data-section="footer"', false);
    }

    public function test_css_injection_payloads_are_rejected(): void
    {
        $response = $this->actingAs($this->admin())->put(route('admin.theme.update'), [
            'colors' => [
                'gold' => 'red; } body { display: none',
            ],
        ]);

        $response->assertSessionHasErrors('colors.gold');
        $this->assertSame([], ThemeSetting::current()->colors);

        $home = $this->get('/');
        $home->assertDontSee('body { display: none', false);
    }

    public function test_admin_can_reset_colors_to_defaults(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->put(route('admin.theme.update'), [
            'colors' => ['gold' => '#112233'],
            'sections' => ['footer' => ['ink' => '#000000']],
        ]);

        $this->actingAs($admin)->delete(route('admin.theme.reset'))->assertRedirect();

        $theme = ThemeSetting::current();
        $this->assertSame([], $theme->colors);
        $this->assertSame([], $theme->sections);
        $this->get('/')->assertDontSee('--color-gold:#112233', false);
    }

    public function test_empty_values_inherit_defaults(): void
    {
        $this->actingAs($this->admin())->put(route('admin.theme.update'), [
            'colors' => ['gold' => ''],
            'sections' => ['hero' => ['ink' => '']],
        ]);

        $theme = ThemeSetting::current();
        $this->assertSame([], $theme->colors);
        $this->assertSame([], $theme->sections);
        $this->assertSame('', $theme->css());
    }
}
