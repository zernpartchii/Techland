<!DOCTYPE html>
<html lang="en">

<head>
    <link rel="stylesheet" href="index.css">
    <link href="//maxcdn.bootstrapcdn.com/bootstrap/4.1.1/css/bootstrap.min.css" rel="stylesheet" id="bootstrap-css">
    <script src="//maxcdn.bootstrapcdn.com/bootstrap/4.1.1/js/bootstrap.min.js"></script>
    <script src="//cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
    <!------ Include the above in your HEAD tag ---------->


    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap"
        rel="stylesheet">
    <title>Techland Status</title>
    <style>
        * {
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;

        }

        .top {
            display: flex;
            justify-content: space-between;
            height: 60px;
            background-color: darkseagreen;
            align-items: center;
            padding: 0px 30px;
        }

        .logo {
            font-size: 49px;
            color: white;
            letter-spacing: 0.5px;
            font-weight: 900;
        }

        .Navbar {
            display: flex;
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

        .container {
            text-align: center;
            margin-top: 100px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: "Poppins", sans-serif;
        }

        .step-wizard {
            background-color: darkseagreen;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .step-wizard-list {
            background: #fff;
            box-shadow: 0 15px 25px rgba(0, 0, 0, 0.1);
            color: #333;
            list-style-type: none;
            border-radius: 10px;
            display: flex;
            padding: 20px 10px;
            position: relative;
            z-index: 10;
        }

        .step-wizard-item {
            padding: 0 20px;
            flex-basis: 0;
            -webkit-box-flex: 1;
            -ms-flex-positive: 1;
            flex-grow: 1;
            max-width: 100%;
            display: flex;
            flex-direction: column;
            text-align: center;
            min-width: 170px;
            position: relative;
        }

        .step-wizard-item+.step-wizard-item:after {
            content: "";
            position: absolute;
            left: 0;
            top: 19px;
            background: #21d4fd;
            width: 100%;
            height: 2px;
            transform: translateX(-50%);
            z-index: -10;
        }

        .progress-count {
            height: 40px;
            width: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            font-weight: 600;
            margin: 0 auto;
            position: relative;
            z-index: 10;
            color: #333;
            background-color: #fff;
            border: 2px solid #21d4fd;
        }

        .progress-label {
            font-size: 14px;
            font-weight: 600;
            margin-top: 10px;
            color: #333;
            opacity: 0.5;
        }

        .current-item .progress-count:before,
        .current-item~.step-wizard-item .progress-count:before {
            display: none;
        }

        .current-item~.step-wizard-item .progress-count:after {
            height: 10px;
            width: 10px;
        }

        .current-item~.step-wizard-item .progress-label {
            opacity: 0.5;
        }

        .current-item .progress-count:after {
            background: #fff;
            border: 2px solid #21d4fd;
        }

        .current-item .progress-count {
            color: #21d4fd;
        }

        .step-wizard-item .progress-count {
            color: #333;
        }

        .tracking-form {
            margin-top: 30px;
            text-align: center;
            margin-bottom: 2rem;
        }

        .tracking-input {
            margin-top: 10px;
            padding: 5px;
        }

        .tracking-button {
            margin-top: 10px;
            padding: 8px 16px;
            background-color: darkseagreen;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
    </style>
</head>

<body>
    <div class="top">
        <div class="logo">TECHLAND</div>
        <div class="Navbar" id="Navbar">
            <a href="{{ route('welcom') }}">Home</a>
            <a href=" {{ route('product') }}">Products</a>
            <a href=" {{ route('cart') }}">Cart</a>
            <a href=" {{ route('status') }}">Status</a>
            <a href=" {{ route('about') }}">About Us</a>
            <a href=" {{ route('dplogin') }}">Logout</a>
        </div>
    </div>

    <div class="container">
        <h1>Order Status</h1>
    </div>
    <div class="tracking-form">
        <form action="{{ route('trackOrder') }}" method="POST">
            @csrf
            <select name="tracking">
                <option selected disabled>Choose tracking number</option>
                @foreach ($track_numbers as $track_number)
                    <option value="{{ $track_number->id }}" @if ($track_number->id == $selectedTrackingNumber) selected @endif>
                        {{ $track_number->id }}</option>
                @endforeach
            </select>
            <button type="submit" class="tracking-button">Track Order</button>
        </form>
    </div>

    <section class="step-wizard">
        <ul class="step-wizard-list">
            <li class="step-wizard-item @if ($status === 'Processed') current-item @endif">
                <span class="progress-count"
                    style="background-color: {{ $status === 'Processed' ? '#21d4fd' : '#ddd' }}; color: {{ $status === 'Processed' ? '#fff' : '#000' }}">1</span>
                <span class="progress-label">Processed</span>
            </li>
            <li class="step-wizard-item @if ($status === 'In Transit') current-item @endif">
                <span class="progress-count"
                    style="background-color: {{ $status === 'In Transit' ? '#56ab2f' : '#ddd' }}; color: {{ $status === 'In Transit' ? '#fff' : '#000' }}">2</span>
                <span class="progress-label">In Transit</span>
            </li>
            <li class="step-wizard-item @if ($status === 'Shipped') current-item @endif">
                <span class="progress-count"
                    style="background-color: {{ $status === 'Shipped' ? '#f3a712' : '#ddd' }}; color: {{ $status === 'Shipped' ? '#fff' : '#000' }}">3</span>
                <span class="progress-label">Shipped</span>
            </li>
            <li class="step-wizard-item @if ($status === 'Delivered') current-item @endif">
                <span class="progress-count"
                    style="background-color: {{ $status === 'Delivered' ? '#2c3e50' : '#ddd' }}; color: {{ $status === 'Delivered' ? '#fff' : '#000' }}">4</span>
                <span class="progress-label">Delivered</span>
            </li>
        </ul>
    </section>

    <div class="container-fluid p-4">
        <div class="w-100 bg-light p-3">
            <h2>ORDERS ITEMS</h2>
            <div class="table-reponsive">
                <table class="table table-striped table-hover">
                    <thead class="table-warning">
                        <tr>
                            <th>#</th>
                            <th>Item Name</th>
                            <th>Quantity</th>
                            <th>Price</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($orders as $order)
                            <form action="{{ route('orderStatus', $order->id) }}"
                                onsubmit="return confirm('Are you sure you want to update the status of this order?')"
                                method="POST">
                                @csrf
                                <tr>
                                    <td>{{ $order->order_id }}</td>
                                    <td>{{ $order->item_name }}</td>
                                    <td>{{ $order->quantity }}</td>
                                    <td>{{ number_format($order->price) }}</td>
                                    <td>{{ number_format($order->price * $order->quantity) }}</td>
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
