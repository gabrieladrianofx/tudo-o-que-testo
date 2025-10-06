<?php

use App\Models\Product;
use App\Models\Products;

use function Pest\Laravel\get;

it('deve listar produtos')
    ->get('/products')
    ->assertOk()
    ->assertSeeTextInOrder([
        'Produto A',
        'Produto B',
    ]);

it('deve listar produtos do banco de dados', function () {
    $product1 = Product::factory()->create();
    $product2 = Product::factory()->create();


    get('/products')
    ->assertOk()
    ->assertSeeTextInOrder([
        'Produto A',
        'Produto B',
        $product1->title,
        $product2->title,
    ]);
});
