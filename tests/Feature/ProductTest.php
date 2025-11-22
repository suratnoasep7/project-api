<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductTest extends TestCase
{
    use RefreshDatabase;

    private User $user;
    private string $token;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();
        $this->token = $this->user->createToken('test-token')->plainTextToken;
    }

    public function test_can_get_list_of_products(): void
    {
        Product::factory()->count(5)->create();

        $response = $this->withToken($this->token)
            ->getJson('/api/products');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => ['id', 'name', 'price', 'stock', 'sku'],
                ],
                'meta' => ['current_page', 'per_page', 'total', 'last_page'],
            ]);
    }

    public function test_can_create_product_with_valid_data(): void
    {
        $productData = [
            'name' => 'Laptop ASUS',
            'description' => 'Gaming laptop',
            'price' => 15000000,
            'stock' => 10,
            'sku' => 'LP-ASUS-001',
            'is_active' => true,
        ];

        $response = $this->withToken($this->token)
            ->postJson('/api/products', $productData);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'message',
                'data' => ['id', 'name', 'price'],
            ]);

        $this->assertDatabaseHas('products', [
            'sku' => 'LP-ASUS-001',
        ]);
    }

    public function test_cannot_create_product_with_duplicate_sku(): void
    {
        Product::factory()->create(['sku' => 'LP-ASUS-001']);

        $productData = [
            'name' => 'Another Laptop',
            'price' => 10000000,
            'stock' => 5,
            'sku' => 'LP-ASUS-001',
        ];

        $response = $this->withToken($this->token)
            ->postJson('/api/products', $productData);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['sku']);
    }

    public function test_cannot_create_product_with_negative_price(): void
    {
        $productData = [
            'name' => 'Test Product',
            'price' => -1000,
            'stock' => 10,
            'sku' => 'TEST-001',
        ];

        $response = $this->withToken($this->token)
            ->postJson('/api/products', $productData);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['price']);
    }

    public function test_can_get_single_product(): void
    {
        $product = Product::factory()->create();

        $response = $this->withToken($this->token)
            ->getJson("/api/products/{$product->id}");

        $response->assertStatus(200)
            ->assertJson([
                'data' => [
                    'id' => $product->id,
                    'name' => $product->name,
                ],
            ]);
    }

    public function test_returns_404_for_non_existent_product(): void
    {
        $response = $this->withToken($this->token)
            ->getJson('/api/products/999999');

        $response->assertStatus(404);
    }

    public function test_can_update_product(): void
    {
        $product = Product::factory()->create([
            'name' => 'Old Name',
            'price' => 10000,
        ]);

        $updateData = [
            'name' => 'New Name',
            'price' => 15000,
        ];

        $response = $this->withToken($this->token)
            ->putJson("/api/products/{$product->id}", $updateData);

        $response->assertStatus(200)
            ->assertJson([
                'data' => [
                    'name' => 'New Name',
                    'price' => '15000.00',
                ],
            ]);

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'name' => 'New Name',
        ]);
    }

    public function test_can_delete_product(): void
    {
        $product = Product::factory()->create();

        $response = $this->withToken($this->token)
            ->deleteJson("/api/products/{$product->id}");

        $response->assertStatus(200)
            ->assertJson(['message' => 'Produk berhasil dihapus']);

        $this->assertSoftDeleted('products', [
            'id' => $product->id,
        ]);
    }

    public function test_can_search_products_by_name(): void
    {
        Product::factory()->create(['name' => 'Laptop ASUS']);
        Product::factory()->create(['name' => 'Mouse Logitech']);
        Product::factory()->create(['name' => 'Laptop Dell']);

        $response = $this->withToken($this->token)
            ->getJson('/api/products?search=Laptop');

        $response->assertStatus(200);

        $products = $response->json('data');
        $this->assertCount(2, $products);
    }

    public function test_can_filter_products_by_active_status(): void
    {
        Product::factory()->count(3)->create(['is_active' => true]);
        Product::factory()->count(2)->create(['is_active' => false]);

        $response = $this->withToken($this->token)
            ->getJson('/api/products?is_active=1');

        $response->assertStatus(200);

        $products = $response->json('data');
        $this->assertCount(3, $products);
    }

    public function test_unauthenticated_user_cannot_access_products(): void
    {
        $response = $this->getJson('/api/products');

        $response->assertStatus(401);
    }
}
