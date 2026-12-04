<!DOCTYPE html>
<html lang="en">

<head>
    <link rel="stylesheet" href="index.css">
    <link href="//maxcdn.bootstrapcdn.com/bootstrap/4.1.1/css/bootstrap.min.css" rel="stylesheet" id="bootstrap-css">
    <script src="//maxcdn.bootstrapcdn.com/bootstrap/4.1.1/js/bootstrap.min.js"></script>
    <script src="//cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
    <!------ Include the above in your HEAD tag ---------->
    <title>Techland Dashboard</title>
    <style>
        * {
            margin: 0;
            padding: 0;
        }

        body {
            background: #e7e7e7;
        }

        .title {
            font-size: 48px;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .subtitle {
            font-size: 24px;
        }

        .top {
            font-family: Verdana;
            display: flex;
            justify-content: space-between;
            height: 60px;
            background-color: darkseagreen;
            align-items: center;
            padding: 0px 30px;
            /* position: fixed; */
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
    <div class="top">
        <div class="logo">TECHLAND</div>
        <div class="Navbar" id="Navbar">
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <a href="{{ route('productList') }}">Product List</a>
            <a href="{{ route('orderList') }}">Order List</a>
            <a href="{{ route('dplogin') }}">Logout</a>
        </div>
    </div>

    <div class="container-fluid p-4">
        <div class="w-100 bg-light p-3">
            <h1 class="mb-3">DASHBOARD</h1>
            <div class="row col-md-12 justify-content-evenly">
                <div class="card col-md-4">
                    <div class="card-header bg-danger">
                        <h3 class="text-center text-white">Total Products</h3>
                    </div>
                    <h2 class="text-center" style="font-size: 80px">{{ number_format($totalProducts) }}</h2>
                </div>
                <div class="card col-md-4">
                    <div class="card-header bg-success">
                        <h3 class="text-center text-white">Total Orders</h3>
                    </div>
                    <h2 class="text-center" style="font-size: 80px">{{ number_format($totalOrders) }}</h2>
                </div>
                <div class="card col-md-4">
                    <div class="card-header bg-primary">
                        <h3 class="text-center text-white">Total Sales</h3>
                    </div>
                    <h2 class="text-center" style="font-size: 80px">{{ number_format($totalSales) }}</h2>
                </div>
            </div>
            <div class="p-3">
                <h2>Latest Product</h2>
                <div class="table-reponsive">
                    <table class="table table-striped table-hover">
                        <thead class="table-warning">
                            <tr>
                                <th>#</th>
                                <th>Item Name</th>
                                <th>Image URL</th>
                                <th>Price</th>
                                <th>Quantity</th>
                                <th>Category</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($recentProducts as $product)
                                <tr>
                                    <td>{{ $product->id }}</td>
                                    <td>{{ $product->item_name }}</td>
                                    <td>
                                        <img src="{{ $product->imageUrl }}" alt="Item Image" class="img-fluid"
                                            width="30" height="30">
                                    </td>
                                    <td>{{ number_format($product->price) }}</td>
                                    <td>{{ $product->quantity }}</td>
                                    <td>{{ $product->category }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="p-3">
                <h2>Recent Order</h2>
                <div class="table-reponsive">
                    <table class="table table-striped table-hover">
                        <thead class="table-warning">
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>Address</th>
                                <th>Email</th>
                                <th>Contact</th>
                                <th>Payment Method</th>
                                <th>Logistics</th>
                                <th>SubTotal</th>
                                <th>Total</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($recentOrders as $order)
                                <form action="{{ route('orderStatus', $order->id) }}"
                                    onsubmit="return confirm('Are you sure you want to update the status of this order?')"
                                    method="POST">
                                    @csrf
                                    <tr>
                                        <td>{{ $order->id }}</td>
                                        <td>{{ $order->name }}</td>
                                        <td>{{ $order->address }}</td>
                                        <td>{{ $order->email }}</td>
                                        <td>{{ $order->contact }}</td>
                                        <td>{{ $order->pmethod }}</td>
                                        <td>{{ $order->logistics }}</td>
                                        <td>{{ number_format($order->subTotal) }}</td>
                                        <td>{{ number_format($order->total) }}</td>
                                        <td>{{ $order->status }}</td>
                                    </tr>
                                </form>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

</body>

</html>
