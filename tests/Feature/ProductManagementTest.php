<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_shows_product_management_interface(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Quản lý kho');
        $response->assertSee('Thêm sản phẩm');
    }

    public function test_user_can_create_a_product(): void
    {
        $response = $this->post('/products', [
            'name' => 'Laptop Dell',
            'price' => 15000000,
            'quantity' => 3,
            'category' => 'Điện tử',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('products', [
            'name' => 'Laptop Dell',
            'category' => 'Điện tử',
            'quantity' => 3,
        ]);
    }

    public function test_quantity_must_not_be_negative(): void
    {
        $response = $this->from('/')->post('/products', [
            'name' => 'Sản phẩm lỗi',
            'price' => 1000,
            'quantity' => -1,
            'category' => 'Khác',
        ]);

        $response->assertRedirect('/');
        $response->assertSessionHasErrors('quantity');
    }
}
