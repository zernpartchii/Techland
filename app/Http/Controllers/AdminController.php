<?php

namespace App\Http\Controllers;

use App\Models\Orders;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    //
    public function dashboard()
    {
        $totalProducts = Product::count();
        $totalOrders = Orders::count();
        $totalSales = DB::table('orders')->sum('total');
        $recentProducts = DB::select('SELECT * FROM `products` LIMIT 5');
        $recentOrders = DB::select('SELECT * FROM `orders` LIMIT 5');
        return view('admin/dashboard', compact('totalProducts', 'totalOrders', 'totalSales', 'recentProducts','recentOrders'));
    }
    public function productList()
    {
        $products = DB::select('SELECT * FROM `products`');
        return view('admin/productList', compact('products'));
    }
    public function addProduct()
    {
        $categories = DB::select('SELECT * FROM `categories`');
        return view('admin/addProduct', compact('categories'));
    }
    public function orderList()
    {
        $orders = DB::select('SELECT * FROM `orders`');
        return view('admin/orderList', compact('orders'));
    }
    public function store(Request $request)
    {
        $table = new Product();
        $table->item_name = $request->input('itemName');
        $table->imageUrl = $request->input('itemImage');
        $table->price = $request->input('itemPrice');
        $table->quantity = $request->input('quantity');
        $table->category = $request->input('categories');
        $table->save();
        return redirect()->route('productList')->with('success', 'Item Added Successfully!');
    }

    public function update(Request $request, $id)
    {
        $table = Product::find($id);
        $table->item_name = $request->input('itemName');
        $table->imageUrl = $request->input('itemImage');
        $table->price = $request->input('itemPrice');
        $table->quantity = $request->input('quantity');
        $table->category = $request->input('categories');
        $table->save();
        return redirect()->route('productList')->with('success', 'Item Updated Successfully!');
    }

    public function editProduct($id)
    {
        $data = Product::find($id);
        $categories = DB::select('SELECT * FROM `categories`');
        return view('admin/editProduct', compact('data', 'categories'));
    }

    public function delete($id)
    {
        Product::destroy($id);
        return redirect()->route('productList')->with('success', 'Item Deleted Successfully!');
    }
}
