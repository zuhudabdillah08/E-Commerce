<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic test example.
     */
    public function test_the_root_redirects_to_the_categories_index(): void
    {
        $response = $this->get('/');

        $response->assertRedirect(route('categories.index'));
    }

    public function test_the_products_index_renders_compiled_blade_content(): void
    {
        $this->get(route('products.index'))
            ->assertOk()
            ->assertSee('Daftar Produk')
            ->assertSee('<table', false)
            ->assertDontSee("@extends('layouts.app')");
    }
}
