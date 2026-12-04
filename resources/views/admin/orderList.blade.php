<!DOCTYPE html>
<html lang="en">

<head>
    <link rel="stylesheet" href="index.css">
    <link href="//maxcdn.bootstrapcdn.com/bootstrap/4.1.1/css/bootstrap.min.css" rel="stylesheet" id="bootstrap-css">
    <script src="//maxcdn.bootstrapcdn.com/bootstrap/4.1.1/js/bootstrap.min.js"></script>
    <script src="//cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
    
    <script src="{{ url('sweetAlert/sweetAlert2.js') }}"></script>
    <!------ Include the above in your HEAD tag ---------->
    <title>Techland Order List</title>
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
    @include('message');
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
            <h2>ORDER LIST</h2>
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
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($orders as $order)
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
                                    <td>
                                        <select name="status" class="form-control">
                                            <option value="{{ $order->status }}" hidden selected>{{ $order->status }}
                                            </option>
                                            <option value="Processed">Processed</option>
                                            <option value="In Transit">In Transit</option>
                                            <option value="Shipped">Shipped</option>
                                            <option value="Delivered">Delivered</option>
                                        </select>
                                    </td>
                                    <td>
                                        <button type="submit" class="btn btn-primary">Save</button>
                                    </td>
                                </tr>
                            </form>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</body>

</html>
