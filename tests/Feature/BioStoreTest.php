<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BioStoreTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_and_protected_dashboard(): void
    {
        $this->get('/')->assertOk();
        $this->get('/admin')->assertRedirect('/login');
        $this->get('/admin/products')->assertRedirect('/login');
        $this->get('/register')->assertOk();
        $this->get('/login')->assertOk();
        $this->post('/register', [
            'name' => 'Owner', 'email' => 'owner@example.test',
            'password' => 'TestPassword123', 'password_confirmation' => 'TestPassword123',
        ])->assertRedirect('/admin');
        $this->assertAuthenticated();
        $this->get('/admin')->assertOk();
        $this->post('/logout')->assertRedirect('/');
        $this->assertGuest();
        $this->post('/login', ['email' => 'owner@example.test', 'password' => 'TestPassword123'])->assertRedirect('/admin');
        $this->assertAuthenticated();
    }

    public function test_crud_image_and_ownership(): void
    {
        Storage::fake('public');
        $owner = User::create(['name' => 'Owner', 'email' => 'owner@example.test', 'password' => 'TestPassword123']);
        $other = User::create(['name' => 'Other', 'email' => 'other@example.test', 'password' => 'TestPassword123']);
        $this->actingAs($owner)->post('/admin/categories', ['name' => 'Shoes'])->assertRedirect('/admin/categories');
        $category = Category::firstOrFail();
        $this->put('/admin/categories/'.$category->id, ['name' => 'Clothes'])->assertRedirect('/admin/categories');
        $this->get('/admin/products/create')->assertOk();
        $data = ['name' => 'Test product', 'category_id' => $category->id, 'quantity' => 2, 'price' => '10.50', 'description' => 'Sample'];
        $file = UploadedFile::fake()->createWithContent('product.png', base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+XBRsAAAAASUVORK5CYII='));
        $this->post('/admin/products', array_merge($data, ['image' => $file, 'user_id' => $other->id]))->assertRedirect('/admin/products');
        $product = Product::firstOrFail();
        $this->assertEquals($owner->id, $product->user_id);
        Storage::disk('public')->assertExists($product->image_path);
        $this->get('/admin/products')->assertOk()->assertSee('Test product');
        $this->get('/admin/products/'.$product->id.'/edit')->assertOk();
        $this->put('/admin/products/'.$product->id, array_merge($data, ['quantity' => 4]))->assertRedirect('/admin/products');
        $this->assertDatabaseHas('products', ['id' => $product->id, 'quantity' => 4]);
        $this->actingAs($other)->get('/admin/products')->assertOk()->assertDontSee('Test product');
        $this->get('/admin/products/'.$product->id.'/edit')->assertForbidden();
        $this->put('/admin/products/'.$product->id, $data)->assertForbidden();
        $this->delete('/admin/products/'.$product->id)->assertForbidden();
        $this->actingAs($owner)->delete('/admin/categories/'.$category->id)->assertSessionHas('error');
        $this->delete('/admin/products/'.$product->id)->assertRedirect('/admin/products');
        Storage::disk('public')->assertMissing($product->image_path);
        $this->delete('/admin/categories/'.$category->id)->assertRedirect('/admin/categories');
        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }

    public function test_pagination_and_category_filter(): void
    {
        $owner = User::create(['name' => 'Owner', 'email' => 'owner@example.test', 'password' => 'TestPassword123']);
        $a = Category::create(['name' => 'A']);
        $b = Category::create(['name' => 'B']);
        for ($i = 1; $i <= 8; $i++) {
            $owner->products()->create(['name' => 'Item '.$i, 'category_id' => $a->id, 'quantity' => 1, 'price' => 5]);
        }
        $owner->products()->create(['name' => 'Other category item', 'category_id' => $b->id, 'quantity' => 1, 'price' => 5]);
        $this->get('/?category_id='.$a->id)->assertOk()->assertViewHas('products', fn ($products) => $products->total() === 8 && $products->count() === 6)->assertDontSee('Other category item');
        $this->get('/?category_id='.$a->id.'&page=2')->assertOk()->assertViewHas('products', fn ($products) => $products->count() === 2);
        $this->actingAs($owner)->get('/admin/products?category_id='.$a->id)->assertOk()->assertViewHas('products', fn ($products) => $products->total() === 8 && $products->count() === 5);
    }
}
