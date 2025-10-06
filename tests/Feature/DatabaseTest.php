<?php

use function Pest\Laravel\assertDatabaseCount;
use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\postJson;

it('should be able to create a product', function () {
    postJson(route('product.store'), ['title' => 'Titulo qualquer'])
        ->assertCreated();

    assertDatabaseHas('products', ['title' => 'Titulo qualquer']);
    assertDatabaseCount('products', 1);
});

it('should be able to update a product', function () {

})->todo();

it('should be able to delete a product', function () {

})->todo();
