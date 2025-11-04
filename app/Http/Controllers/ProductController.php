<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index()
    {
        $products = $this->getProducts();
        $total = array_sum(array_column($products, 'total_value'));

        return view('products', compact('products', 'total'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_name' => 'required|string',
            'quantity' => 'required|integer|min:1',
            'price' => 'required|numeric|min:0',
        ]);

        $products = $this->getProducts();

        $newProduct = [
            'product_name' => $request->product_name,
            'quantity' => $request->quantity,
            'price' => $request->price,
            'datetime' => now()->format('Y-m-d H:i:s'),
            'total_value' => $request->quantity * $request->price,
        ];

        $products[] = $newProduct;

        Storage::disk('local')->put('products.json', json_encode($products, JSON_PRETTY_PRINT));
        Storage::disk('local')->put('products.xml', $this->toXml($products));

        return response()->json(['success' => true, 'products' => $products]);
    }

    public function update(Request $request)
    {
        $products = $this->getProducts();
        $index = $request->index;

        if (isset($products[$index])) {
            $products[$index]['product_name'] = $request->product_name;
            $products[$index]['quantity'] = $request->quantity;
            $products[$index]['price'] = $request->price;
            $products[$index]['total_value'] = $request->quantity * $request->price;
            $products[$index]['datetime'] = now()->format('Y-m-d H:i:s');

            Storage::disk('local')->put('products.json', json_encode($products, JSON_PRETTY_PRINT));
            Storage::disk('local')->put('products.xml', $this->toXml($products));

            return response()->json(['success' => true, 'products' => $products]);
        }

        return response()->json(['success' => false]);
    }

    private function getProducts()
    {
        if (!Storage::exists('products.json')) {
            return [];
        }

        return json_decode(Storage::get('products.json'), true);
    }

    private function toXml($products)
    {
        $xml = new \SimpleXMLElement('<products/>');

        foreach ($products as $product) {
            $item = $xml->addChild('product');
            foreach ($product as $key => $value) {
                $item->addChild($key, htmlspecialchars($value));
            }
        }

        return $xml->asXML();
    }
}
