<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\ProductService;

class ProductController extends Controller
{
    protected $service;

    public function __construct(ProductService $service)
    {
        $this->service = $service;
    }

    public function index(Request $request)
    {
        return response()->json(
            $this->service->getAll($request->all())
        );
    }

    public function show($id)
    {
        return response()->json(
            $this->service->getOne($id)
        );
    }

    public function store(Request $request)
    {
        return response()->json(
            $this->service->create($request->all())
        );
    }

    public function update(Request $request, $id)
    {
        return response()->json(
            $this->service->update($id, $request->all())
        );
    }

    public function destroy($id)
    {
        return response()->json(
            $this->service->delete($id)
        );
    }
}
}
