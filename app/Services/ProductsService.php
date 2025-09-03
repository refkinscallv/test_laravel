<?php

namespace App\Services;

use Illuminate\Http\Request;
use App\Models\Products;
use Faker\Factory as Faker;

class ProductsService extends Base
{
    public function list()
    {
        return $this->handler(function() {
            $products = Products::orderBy('id', 'desc')->get()->toArray();

            return $this->json(true, 200, 'Successfully retrieved product data', $products);
        }, false, function($e) {
            return $this->json(false, 500, 'Internal server error: '. $e->getMessage());
        });
    }

    public function get(int $id)
    {
        return $this->handler(function() use($id) {
            $product = Products::findOrFail($id);

            return $this->json(true, 200, 'Successfully get product data', $product);
        }, false, function($e) {
            return $this->json(false, 500, 'Internal server error: '. $e->getMessage());
        });
    }

    public function store(Request $data)
    {
        return $this->handler(function () use ($data) {
            $faker = Faker::create();

            $product = Products::create([
                'name'        => $data->input('name', $faker->unique()->words(2, true)),
                'description' => $data->input('description', $faker->sentence(10)),
                'qty'         => $data->input('qty', $faker->numberBetween(1, 100)),
                'price'       => $data->input('price', $faker->randomFloat(2, 10, 9999)),
            ]);

            if (!$product) {
                return $this->json(false, 400, 'Failed to create new product');
            }

            return $this->json(true, 201, 'New product successfully created', $product);
        }, true, function ($e) {
            return $this->json(false, 500, 'Internal server error: ' . $e->getMessage());
        });
    }

    public function update(Request $data, $id)
    {
        return $this->handler(function () use ($data, $id) {
            $product = Products::find($id);

            if (!$product) {
                return $this->json(false, 404, 'Product not found');
            }

            $faker = Faker::create();

            $product->update([
                'name'        => $data->input('name', $product->name ?? $faker->unique()->words(2, true)),
                'description' => $data->input('description', $product->description ?? $faker->sentence(10)),
                'qty'         => $data->input('qty', $product->qty ?? $faker->numberBetween(1, 100)),
                'price'       => $data->input('price', $product->price ?? $faker->randomFloat(2, 10, 9999)),
            ]);

            return $this->json(true, 200, 'Product successfully updated', $product->fresh());
        }, true, function ($e) {
            return $this->json(false, 500, 'Internal server error: ' . $e->getMessage());
        });
    }

    public function delete($id)
    {
        return $this->handler(function () use ($id) {
            $product = Products::findOrFail($id);
            $product->delete();

            return $this->json(true, 200, 'Product successfully deleted');
        }, true, function ($e) {
            return $this->json(false, 500, 'Internal server error: ' . $e->getMessage());
        });
    }
}
