<?php

namespace Tests\Unit;

use App\Models\Product;
use App\Services\ProductService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductServiceTest extends TestCase
{
    use RefreshDatabase;

    private ProductService $productService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->productService = new ProductService();
    }

    public function test_can_create_product(): void
    {
        $productData = [
            'name' => 'Test Product',
            'description' => 'Test Description',
            'price' => 10000,
            'stock' => 5,
            'sku' => 'TEST-001',
            'is_active' => true,
        ];

        $product = $this->productService->create($productData);

        $this->assertInstanceOf(Product::class, $product);
        $this->assertEquals('Test Product', $product->name);
        $this->assertDatabaseHas('products', ['sku' => 'TEST-001']);
    }

    public function test_can_update_product(): void
    {
        $product = Product::factory()->create([
            'name' => 'Old Name',
            'price' => 10000,
        ]);

        $updatedProduct = $this->productService->update($product, [
            'name' => 'New Name',
            'price' => 15000,
        ]);

        $this->assertEquals('New Name', $updatedProduct->name);
        $this->assertEquals('15000.00', $updatedProduct->price);
    }

    public function test_can_delete_product(): void
    {
        $product = Product::factory()->create();

        $result = $this->productService->delete($product);

        $this->assertTrue($result);
        $this->assertSoftDeleted('products', ['id' => $product->id]);
    }

    public function test_can_get_product_by_id(): void
    {
        $product = Product::factory()->create();

        $foundProduct = $this->productService->getById($product->id);

        $this->assertInstanceOf(Product::class, $foundProduct);
        $this->assertEquals($product->id, $foundProduct->id);
    }

    public function test_can_add_stock(): void
    {
        $product = Product::factory()->create(['stock' => 10]);

        $updatedProduct = $this->productService->updateStock($product, 5, 'add');

        $this->assertEquals(15, $updatedProduct->stock);
    }

    public function test_can_reduce_stock(): void
    {
        $product = Product::factory()->create(['stock' => 10]);

        $updatedProduct = $this->productService->updateStock($product, 3, 'reduce');

        $this->assertEquals(7, $updatedProduct->stock);
    }

    public function test_cannot_reduce_stock_below_zero(): void
    {
        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('Stok tidak mencukupi');

        $product = Product::factory()->create(['stock' => 5]);

        $this->productService->updateStock($product, 10, 'reduce');
    }

    public function test_can_get_active_products(): void
    {
        Product::factory()->count(3)->create(['is_active' => true, 'stock' => 10]);
        Product::factory()->count(2)->create(['is_active' => false, 'stock' => 10]);
        Product::factory()->create(['is_active' => true, 'stock' => 0]);

        $activeProducts = $this->productService->getActiveProducts();

        $this->assertCount(3, $activeProducts);
    }

    public function test_can_filter_products_by_price_range(): void
    {
        Product::factory()->create(['price' => 5000]);
        Product::factory()->create(['price' => 10000]);
        Product::factory()->create(['price' => 15000]);
        Product::factory()->create(['price' => 20000]);

        $products = $this->productService->getAll([
            'min_price' => 8000,
            'max_price' => 16000,
            'per_page' => 100,
        ]);

        $this->assertCount(2, $products->items());
    }
}
