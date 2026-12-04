<!DOCTYPE html>
<html lang="en">

<link href="//maxcdn.bootstrapcdn.com/bootstrap/4.1.1/css/bootstrap.min.css" rel="stylesheet" id="bootstrap-css">
<script src="//maxcdn.bootstrapcdn.com/bootstrap/4.1.1/js/bootstrap.min.js"></script>
<script src="//cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
<!------ Include the above in your HEAD tag ---------->

<head>
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:400,600,700,800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css"
        integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
    <link rel="stylesheet" href="index.css">

    <script src="{{ url('sweetAlert/sweetAlert2.js') }}"></script>
    <title>Techland Cart</title>

    <style>
        .cart-wrap {
            padding: 40px 0;
            font-family: 'Open Sans', sans-serif;
            margin-top: 10rem;
        }

        .main-heading {
            font-size: 19px;
            margin-bottom: 20px;
        }

        .table-cart table {
            width: 100%;

        }

        .table-cart thead {
            border-bottom: 1px solid #e5e5e5;
            margin-bottom: 5px;
        }

        .table-cart thead tr th {
            padding: 8px 0 18px;
            color: #484848;
            font-size: 15px;
            font-weight: 400;
        }

        .table-cart tr td {
            padding: 40px 0 27px;
            vertical-align: middle;
        }

        .table-cart tr td:nth-child(1) {
            width: 52%;
        }

        .table-cart tr td:nth-child(2) {
            width: 26%;
        }

        .table-cart tr td:nth-child(3) {
            width: 13.333%;
        }

        .table-cart tr td:nth-child(4) {
            width: 8.667%;
            text-align: right;
        }

        .table-cart tr td .img-product {
            width: 72px;
            float: left;
            margin-left: 8px;
            margin-right: 31px;
            line-height: 63px;
        }

        .table-cart tr td .img-product img {
            width: 100%;
        }

        .table-cart tr td .name-product {
            font-size: 15px;
            color: #484848;
            padding-top: 8px;
            line-height: 24px;
            width: 50%;
        }

        .table-cart tr td .price {
            text-align: right;
            line-height: 64px;
            margin-right: 40px;
            color: #989898;
            font-size: 16px;
            font-family: 'Nunito';
        }

        .table-cart tr td .quanlity {
            position: relative;
        }

        .product-count .qtyminus,
        .product-count .qtyplus {
            width: 34px;
            height: 34px;
            background: transparent;
            text-align: center;
            font-size: 19px;
            line-height: 34px;
            color: #000;
            cursor: pointer;
            font-weight: 600;
        }

        .product-count .qtyminus {
            line-height: 32px;
        }

        .product-count .qtyminus {
            border-radius: 3px 0 0 3px;
        }

        .product-count .qtyplus {
            border-radius: 0 3px 3px 0;
        }

        .product-count .qty {
            width: 60px;
            text-align: center;
            border: none;
        }

        .count-inlineflex {
            display: inline-flex;
            border: solid 2px #ccc;
            border-radius: 20px;
        }

        .total {
            font-size: 24px;
            font-weight: 600;
            color: #8660e9;
        }

        .display-flex {
            display: flex;
        }

        .align-center {
            align-items: center;
        }


        input:focus {
            outline: none;
            box-shadow: none;
        }

        .round-black-btn {
            border-radius: 25px;
            background: #212529;
            color: #fff;
            padding: 8px 35px;
            display: inline-block;
            border: solid 2px #212529;
            transition: all 0.5s ease-in-out 0s;
            cursor: pointer;
        }

        .round-black-btn:hover,
        .round-black-btn:focus {
            background: transparent;
            color: #212529;
            text-decoration: none;
        }

        .cart-totals {
            border-radius: 3px;
            background: #e7e7e7;
            padding: 25px;
        }

        .cart-totals h3 {
            font-size: 19px;
            color: #3c3c3c;
            letter-spacing: 1px;
            font-weight: 500;
        }

        .cart-totals table {
            width: 100%;
        }

        .cart-totals table tr th,
        .cart-totals table tr td {
            width: 50%;
            padding: 3px 0;
            vertical-align: middle;
        }

        .cart-totals table tr td:last-child {
            text-align: right;
        }

        .cart-totals table tr td.subtotal {
            font-size: 20px;
            color: #6f6f6f;
        }

        .cart-totals table tr td.free-shipping {
            font-size: 14px;
            color: #6f6f6f;
        }

        .cart-totals table tr.total-row td {
            padding-top: 25px;
        }

        .cart-totals table tr td.price-total {
            font-size: 24px;
            font-weight: 600;
            color: #8660e9;
        }

        .btn-cart-totals {
            text-align: center;
            margin-top: 60px;
            margin-bottom: 20px;
        }

        .btn-cart-totals .round-black-btn {
            margin: 10px 0;
        }

        .top {
            font-family: Verdana;
            display: flex;
            justify-content: space-between;
            height: 60px;
            background-color: darkseagreen;
            align-items: center;
            padding: 0px 30px;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 999;
        }

        .logo {
            font-size: 49px;
            color: white;
            letter-spacing: 0.5px;
            font-weight: 900;

        }



        .Navbar {
            display: flex;
            justify-content: flex-end;
            align-items: center;
        }

        .Navbar a {
            padding: 5px 10px;
            color: white;
            text-decoration: none;
            font-size: 20px;
            margin-right: 10px;
        }

        .Navbar a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>
    
    @include('message');
    <div class="top">
        <div class="logo">TECHLAND Cart</div>
        <div class="Navbar" id="Navbar">
            <a href="{{ route('welcom') }}">Home</a>
            <a href="{{ route('product') }}">Products</a>
            <a href=" {{ route('cart') }}">Cart</a>
            <a href=" {{ route('status') }}">Status</a>
            <a href="{{ route('about') }}">About Us</a>
            <a href="{{ route('dplogin') }}">Logout</a>
        </div>
    </div>


    <div class="cart-wrap">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <form action="{{ route('saveQty') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="main-heading">Shopping Cart</div>
                            <button type="submit" class="btn btn-sm btn-primary">Save Changes</button>
                        </div>
                        <div class="table-cart">
                            <table>
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Item name</th>
                                        <th>Image</th>
                                        <th>Category</th>
                                        <th class="text-center">Price</th>
                                        <th class="text-center">Quantity</th>
                                        <th class="text-center">Total</th>
                                        <th>Actions</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($carts as $cart)
                                        <tr class="border-bottom">
                                            <input type="hidden" name="cart_id[]" value="{{ $cart->id }}">
                                            <th style="width: 5%">{{ $cart->id }}</th>
                                            <td>{{ $cart->item_name }}</td>
                                            <td class="text-center">
                                                <img src="{{ $cart->imageUrl }}" alt="Item Image" width="30">
                                            </td>
                                            <td>{{ $cart->category }}</td>
                                            <td class="text-center">{{ number_format($cart->price) }}</td>
                                            <td class="text-center">
                                                <input type="number" name="qty[]" id="qty"
                                                    value="{{ $cart->qty }}" class="text-center" style="width: 50px;">
                                            </td>
                                            <td class="text-center">
                                                {{ number_format($cart->price * $cart->qty) }}
                                            </td>
                                            <td>
                                                <a href="{{ route('deleteCart', $cart->id) }}"
                                                    class="btn btn-danger">Delete</a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </form>
                    <!-- /.table-cart -->
                </div>
                <!-- /.col-lg-8 -->
                <div class="col-lg-4">
                    <div class="cart-totals">
                        <h3>Cart Totals</h3>
                        <form action="#" method="get" accept-charset="utf-8">
                            <table>
                                <tbody>
                                    <tr>
                                        <td>Subtotal</td>
                                        <td class="subtotal"></td>
                                    </tr>
                                    <tr>
                                        <td>Shipping</td>
                                        <td class="free-shipping">Free Shipping</td>
                                    </tr>
                                    <tr class="total-row">
                                        <td>Total</td>
                                        @foreach ($totals as $total)
                                            <td class="price-total">{{ number_format($total->total) }}</td>
                                        @endforeach
                                    </tr>
                                </tbody>
                            </table>
                            <div class="btn-cart-totals">
                                <a href="{{ route('product') }}" class="update round-black-btn" title="">Continue
                                    Shopping </a>
                                <a href="{{ route('checkout') }}" class="checkout round-black-btn"
                                    title="">Proceed to Checkout</a>
                            </div>
                            <!-- /.btn-cart-totals -->
                        </form>
                        <!-- /form -->
                    </div>
                    <!-- /.cart-totals -->
                </div>
                <!-- /.col-lg-4 -->
            </div>
        </div>
    </div>
</body>

</html>
