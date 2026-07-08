<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    private $filePath = 'datastore.json';

    public function index()
    {
        return view('index');
    }

    public function fetch()
    {
        $products = [];
        if (Storage::exists($this->filePath)) {
            $products = json_decode(Storage::get($this->filePath), true);
            
            usort($products, function($a, $b) {
                return strtotime($b['datetime']) - strtotime($a['datetime']);
            });
        }
        return response()->json($products);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'quantity' => 'required|numeric',
            'price' => 'required|numeric',
        ]);

        $products = [];
        if (Storage::exists($this->filePath)) {
            $products = json_decode(Storage::get($this->filePath), true) ?? [];
        }

        $newProduct = [
            'id' => uniqid(),
            'name' => $request->name,
            'quantity' => $request->quantity,
            'price' => $request->price,
            'datetime' => now()->toDateTimeString()
        ];

        $products[] = $newProduct;
        Storage::put($this->filePath, json_encode($products, JSON_PRETTY_PRINT));

        return response()->json(['success' => true, 'product' => $newProduct]);
    }
    
    public function update(Request $request, $id)
    {
        $products = json_decode(Storage::get($this->filePath), true);
        
        foreach ($products as &$product) {
            if ($product['id'] === $id) {
                $product['name'] = $request->name;
                $product['quantity'] = $request->quantity;
                $product['price'] = $request->price;
                break;
            }
        }
        
        Storage::put($this->filePath, json_encode($products, JSON_PRETTY_PRINT));
        return response()->json(['success' => true]);
    }
}