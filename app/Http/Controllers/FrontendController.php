<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Product;
use App\Models\Category;

class FrontendController extends Controller
{
    public function index()
    {
        $products = Product::orderBy('created_at', 'desc')->take(8)->get();
        return view("frontend.index", compact('products'));
    }

    public function list()
    {
        $categories = Category::all();
        $products = Product::orderBy('created_at','DESC')->paginate(3);
        return view('frontend.list')->with('products',$products)->with('categories', $categories);
    }

    public function show($id)
    {
        $categories = Category::all();
        return view('frontend.show')->with('product', Product::findOrFail($id))->with('categories',$categories);
    }

    public function getBySearch(Request $request)
    {
        $keyword = !empty($request->input('keyword')) ? $request->input('keyword') : "";
        if ($keyword != "") {
            return view('frontend.search')
                ->with('products', Product::where('name', 'LIKE', '%' . $keyword . '%')->paginate(8))
                ->with('keyword', $keyword);
        } else {
            return view('frontend.search')
                ->with('products', Product::paginate(8))
                ->with('keyword', $keyword);
        }
    }

    public function getByCategory($id = 0) {
        $categories = Category::all();
        if (!$id && $categories->isNotEmpty()) {
            $id = $categories->first()->id;
        }
        
        $products = Product::where('category_id', $id)->paginate(8);
        
        return view('frontend.category')
            ->with('products', $products)
            ->with('categories', $categories)
            ->with('current_category_id', $id);
    }
}
