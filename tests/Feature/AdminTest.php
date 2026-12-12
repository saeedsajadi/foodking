<?php

namespace Tests\Feature;

use App\Enums\ContactStatus;
use App\Enums\UserRole;
use App\Models\ContactMessage;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminTest extends TestCase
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

    public function test_admin_can_log_in_and_reach_dashboard(): void
    {
        $user = User::factory()->create([
            'email' => 'login@example.com',
            'password' => 'Password!12345',
            'role' => UserRole::SuperAdmin,
            'is_active' => true,
            'must_change_password' => false,
        ]);

        $this->post(route('admin.login'), [
            'email' => 'login@example.com',
            'password' => 'Password!12345',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_editor_cannot_access_settings_or_messages(): void
    {
        $editor = User::factory()->create([
            'role' => UserRole::Editor,
            'is_active' => true,
            'must_change_password' => false,
        ]);

        $this->actingAs($editor)->get(route('admin.settings.edit'))->assertForbidden();
        $this->actingAs($editor)->get(route('admin.messages.index'))->assertForbidden();
        $this->actingAs($editor)->get(route('admin.products.index'))->assertOk();
    }

    public function test_sales_cannot_access_content_but_can_access_messages(): void
    {
        $sales = User::factory()->create([
            'role' => UserRole::Sales,
            'is_active' => true,
            'must_change_password' => false,
        ]);

        $this->actingAs($sales)->get(route('admin.products.index'))->assertForbidden();
        $this->actingAs($sales)->get(route('admin.messages.index'))->assertOk();
    }

    public function test_product_update_normalizes_qr_address(): void
    {
        $admin = $this->admin();
        $product = Product::query()->where('slug', 'mazafati')->firstOrFail();

        $response = $this->actingAs($admin)->put(route('admin.products.update', $product), [
            'category_id' => $product->category_id,
            'name' => $product->name,
            'slug' => $product->slug,
            'description' => $product->description,
            'status' => 'published',
            'image_alt' => $product->image_alt,
            'is_featured' => '1',
            'qr_path' => 'https://example.com/scan/admin-test',
        ]);

        $response->assertRedirect(route('admin.products.edit', $product));
        $this->assertSame('/scan/admin-test', $product->fresh()->qr_path);
    }

    public function test_opening_a_message_marks_it_read(): void
    {
        $admin = $this->admin();
        $message = ContactMessage::query()->create([
            'full_name' => 'Jane Doe',
            'company' => 'Acme Foods',
            'email' => 'jane@acme.example',
            'product_interest' => 'Dates',
            'message' => 'Hello',
            'status' => ContactStatus::New,
            'source' => 'web',
        ]);

        $this->actingAs($admin)->get(route('admin.messages.show', $message))->assertOk();

        $this->assertNotNull($message->fresh()->read_at);
    }
}
