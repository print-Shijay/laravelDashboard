<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
         $products = DB::table('products')->get();
        $category = $products->pluck('category')->unique()->sort();
        return view('dashboard', compact('products', 'category'));
    }

    public function create()
    {
        return view('add-product');
    }

    public function store(Request $request)
    {
       //validate the request
        $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:0',
            'manufacturer' => 'required|string|max:255',
            'rating' => 'required|numeric|min:0|max:5',
            'active' => 'boolean',
        ]);



        DB::table('products')->insert([
            'name' => $request->input('name'),
            'category' => $request->input('category'),
            'description' => $request->input('description'),
            'price' => $request->input('price'),
            'quantity' => $request->input('quantity'),
            'manufacturer' => $request->input('manufacturer'),
            'rating' => $request->input('rating'),
            'isActive' => $request->boolean('active'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect(route('home'))->with('success', 'Product added successfully!');

    }

    public function show($id)
    {
        $product = DB::table('products')->where('id', $id)->get();
        return view('show-product', compact('product'));
    }

    public function search(Request $request)
    {
        $query = DB::table('products');


        // Search by name, description, category
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Filter by category
        if ($request->filled('category')) {
            $query->where('category', $request->input('category'));
        }

        // Filter by price
        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->input('min_price'));
        }

        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->input('max_price'));
        }

        $products = $query->get();


        $category = DB::table('products')->distinct()->pluck('category');
        return view('products-table', compact('products', 'category'));
    }


    public function edit($id)
    {
        $product = DB::table('products')->where('id', $id)->get();

        return view('edit-product', compact('product'));
    }


    public function update(Request $request)
    {
 //validate the request
        $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:0',
            'manufacturer' => 'required|string|max:255',
            'rating' => 'required|numeric|min:0|max:5',
            'active' => 'boolean',
        ]);



        DB::table('products')->where('id', $request->input('id'))->update([
            'name' => $request->input('name'),
            'category' => $request->input('category'),
            'description' => $request->input('description'),
            'price' => $request->input('price'),
            'quantity' => $request->input('quantity'),
            'manufacturer' => $request->input('manufacturer'),
            'rating' => $request->input('rating'),
            'isActive' => $request->boolean('active'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect(route('home'))->with('success', 'Product Edited successfully!');

    }

    public function destroy($id)
    {
        DB::table('products')->where('id', $id)->delete();
        return redirect(route('home'))->with('success', 'Product Deleted successfully!');
    }
}
