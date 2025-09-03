<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\ProductsService;

class ProductController extends Controller
{
    private ProductsService $service;

    public function __construct(ProductsService $service)
    {
        $this->service = $service;
    }

    public function index()
    {
        $productList = $this->service->list();

        return $this->template('product', [
            'product' => $productList
        ]);
    }

    public function get(int $id)
    {
        $productGet = $this->service->get($id);

        return response()
            ->json($productGet)
            ->setStatusCode($productGet['code']);
    }

    public function store(Request $request)
    {
        $productStore = $this->service->store($request);

        return redirect()
            ->route('index')
            ->with('alert', $productStore)
            ->setStatusCode($productStore['code']);
    }

    public function update(Request $request, int $id)
    {
        $productUpdate = $this->service->update($request, $id);

        return redirect()
            ->route('index')
            ->with('alert', $productUpdate)
            ->setStatusCode($productUpdate['code']);
    }

    public function delete(int $id)
    {
        $productDelete = $this->service->delete($id);

        return redirect()
            ->route('index')
            ->with('alert', $productDelete)
            ->setStatusCode($productDelete['code']);
    }
}
