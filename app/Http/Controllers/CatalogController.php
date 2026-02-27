<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;

class CatalogController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::query();

        // поиск
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // фильтр
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        // сортировка
        if ($request->sort == 'price_asc') {
            $query->orderBy('price', 'asc');
        }

        if ($request->sort == 'price_desc') {
            $query->orderBy('price', 'desc');
        }

        $products = $query->paginate(9)->withQueryString();

        $categories = Category::all();

        return view('catalog', compact('products', 'categories'));
    }
}