<!DOCTYPE html>
<html lang="en">

<head>
    <link rel="stylesheet" href="index.css">
    <link href="//maxcdn.bootstrapcdn.com/bootstrap/4.1.1/css/bootstrap.min.css" rel="stylesheet" id="bootstrap-css">
    <script src="//maxcdn.bootstrapcdn.com/bootstrap/4.1.1/js/bootstrap.min.js"></script>
    <script src="//cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>

    <!------ Include the above in your HEAD tag ---------->
    <title>Techland Edit Product</title>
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
            <div class="d-flex justify-content-center">
                <form action="{{ route('update', $data->id) }}" method="POST" class="col-6 mt-3"
                    onsubmit="return confirm('Are you sure you want to saved changes?')">
                    @csrf
                    <h2>Edit Product</h2>
                    <div class="mb-3">
                        <label for="">Item Name</label>
                        <input type="text" name="itemName" value="{{ $data->item_name }}" required
                            class="form-control">
                    </div>
                    <div class="mb-3">
                        <label for="">Item Image (URL)</label>
                        <input type="text" name="itemImage" value="{{ $data->imageUrl }}" required
                            class="form-control">
                    </div>
                    <div class="mb-3">
                        <label for="">Item Price</label>
                        <input type="number" name="itemPrice" value="{{ $data->price }}" required
                            class="form-control">
                    </div>
                    <div class="mb-3">
                        <label for="">Quantity</label>
                        <input type="number" name="quantity" value="{{ $data->quantity }}" required
                            class="form-control">
                    </div>
                    <div class="mb-3">
                        <label for="">Category</label>
                        <select name="categories" required class="form-control">
                            @foreach ($categories as $category)
                                <option value="{{ $category->name == $data->category ? '' : $data->category }}"
                                    selected hidden>{{ $category->name == $data->category ? '' : $data->category }}
                                </option>
                                <option value="{{ $category->name }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="d-flex align-items-center mb-3">
                        <button type="submit" class="btn btn-primary mr-3">Save Changes</button>
                        <a href="{{ route('productList') }}" class="btn btn-danger">Back</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

</body>

</html>
