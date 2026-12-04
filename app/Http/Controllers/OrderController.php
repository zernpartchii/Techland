<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\OrderItem;
use App\Models\Orders;
use App\Models\Product;
use Illuminate\Support\Facades\Session;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $allProducts = Product::all();
        return view('product',compact('allProducts'));
        
    }

    public function addToCart($id)
    {
        $userID = Session::get('userID');
        DB::select("INSERT INTO cart(userID, orderID) VALUES($userID, $id)");
        return redirect('product')->with('success', 'Item Added to Cart!');
    }

    public function cart()
    {
        $userID = Session::get('userID');
        $carts = DB::select("SELECT * FROM products p JOIN cart c ON p.id=c.orderID WHERE c.userID=$userID");
        $totals = DB::select("SELECT SUM(p.price) * SUM(c.qty) as 'total' FROM products p JOIN cart c ON p.id=c.orderID WHERE c.userID=$userID");
        return view('cart', compact('carts', 'totals'));
    }

    public function saveQty(Request $request)
    {
        $cartIds = $request->input('cart_id', []);
        $quantities = $request->input('qty', []);

        foreach ($cartIds as $index => $cartId) {
            $cartItem = Cart::find($cartId);

            if ($cartItem) {
                $qty = intval($quantities[$index]);
                if ($qty > 0) {
                    $cartItem->qty = $qty;
                    $cartItem->save();
                }
            }
        }
        return redirect()->back()->with('success', 'Quantities updated successfully.');
    }


    public function deleteCart($id)
    {
        Cart::destroy($id);
        return redirect()->route('cart')->with('success', 'Item Removed!');
    }

    public function checkout()
    {
        $userID = Session::get('userID');
        $totals = DB::select("SELECT SUM(p.price) * SUM(c.qty) as 'total' FROM products p JOIN cart c ON p.id=c.orderID WHERE c.userID=$userID");
        return view('checkout', compact('totals'));
    }

    public function purchase(Request $request)
    {
        $userID = Session::get('userID');
        $table = new Orders();
        $table->name = $request->input('name');
        $table->address = $request->input('address');
        $table->landmark = $request->input('landmark');
        $table->email = $request->input('email');
        $table->contact = $request->input('contact');
        $table->pmethod = $request->input('payment');
        $table->logistics = $request->input('logistics');
        $table->userID = $userID;
        $table->subTotal = $request->input('subTotal');
        $table->total = $request->input('total');
        $table->save();

        $orderID = $table->id;

        $cartItems = DB::select("SELECT * FROM products p JOIN cart c ON p.id=c.orderID WHERE c.userID=$userID");

        foreach ($cartItems as $cartItem) {
            $orderItem = new OrderItem();
            $orderItem->order_id = $orderID;
            $orderItem->item_name = $cartItem->item_name;
            $orderItem->quantity = $cartItem->qty;
            $orderItem->price = $cartItem->price;
            $orderItem->save();
        }
        return redirect()->route('product')->with('success', 'Purchased Successfully!');
    }

    public function orderStatus(Request $request, $id)
    {
        $table = Orders::find($id);
        $table->status = $request->input('status');
        $table->save();
        return redirect()->route('orderList')->with('success', 'Order Status Updated Successfully!');
    }

    public function status()
    {
        $orders = DB::select('SELECT * FROM `order_items`');
        $userID = Session::get('userID');
        $status = '';
        $selectedTrackingNumber = Session::get('selectedTrackingNumber');
        $track_numbers = DB::select("SELECT * FROM `orders` WHERE userID=$userID");
        return view('status', compact('status','track_numbers', 'selectedTrackingNumber', 'orders'));
    }
    public function trackOrder(Request $request)
    {
        $orders = DB::select('SELECT * FROM `order_items`');
        $input = $request->input('tracking');
        $userID = Session::get('userID');

        $selectedTrackingNumber = $input;
        Session::put('selectedTrackingNumber', $input);

        $track_status = DB::select("SELECT status FROM `orders` WHERE id = $input");
        $track_numbers = DB::select("SELECT * FROM `orders` WHERE userID = $userID");

        if (!empty($track_status)) {
            $status = $track_status[0]->status;
        } else {
            $status = 'Unknown'; 
        }
        return view('status', compact('status', 'track_numbers', 'selectedTrackingNumber', 'orders'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('product');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        //
    }
}
