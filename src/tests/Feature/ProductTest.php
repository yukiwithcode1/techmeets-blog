<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductTest extends TestCase
{
    use RefreshDatabase;

    private array $input = ['name' => 'りんご', 'price' => 100, 'description' => '赤い', 'stock' => 5, 'category' => '果物'];

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    // 登録 → 見る → 直す → 消す を、順番に全部
    public function test_login_user_can_manage_product(): void
    {
        $this->actingAs(User::factory()->create());

        $this->post('/products', $this->input)->assertRedirect('/products');
        $id = Product::firstOrFail()->id;

        $this->get('/products')->assertStatus(200)->assertSee('りんご');
        $this->get('/products/' . $id)->assertStatus(200)->assertSee('りんご');
        $this->get('/products/' . $id . '/edit')->assertStatus(200);

        $this->post('/products/' . $id . '/update', array_merge($this->input, ['name' => 'みかん']));
        $this->assertDatabaseHas('products', ['id' => $id, 'name' => 'みかん']);

        $this->post('/products/' . $id . '/delete')->assertRedirect('/products');
        $this->assertDatabaseCount('products', 0);
    }

    public function test_guest_cannot_create_product(): void
    {
        $this->post('/products', $this->input)->assertRedirect('/login');
        $this->assertDatabaseCount('products', 0);
    }

    public function test_empty_name_is_rejected(): void
    {
        $this->actingAs(User::factory()->create())
            ->post('/products', array_merge($this->input, ['name' => '']))
            ->assertSessionHasErrors('name');
    }
}
