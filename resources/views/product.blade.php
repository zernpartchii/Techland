<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Techland Products</title>
    <script src="{{ url('sweetAlert/sweetAlert2.js') }}"></script>
    <link rel="stylesheet" type="text/css" href="style.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Merriweather+Sans&display=swap');

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-size: 1.7rem;
            font-family: 'Merriweather Sans', sans-serif;
            background: rgb(254, 252, 252);
            align-items: center;
            color: #ececec;
            padding: 4rem;
        }

        h2 {
            text-align: center;
            margin-bottom: 5rem;
            font-size: 4rem;
        }

        .all-products {
            display: flex;
            align-items: center;
            justify-content: center;
            flex-wrap: wrap;
        }

        .product {
            overflow: hidden;
            background: #ffffff;
            color: #21201e;
            text-align: center;
            width: 240px;
            height: 400px;
            padding: 2rem;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            border-radius: 1.2rem;
            margin: 2rem;
        }

        .product .product-title,
        .product .product-price {
            font-size: 18px;
        }

        .product:hover img {
            scale: 1.1;
        }

        .product:hover {
            box-shadow: 5px 15px 25px #eeeeee;
        }

        .product img {
            height: 200px;
            margin: 1rem;
            transition: all 0.3s;
        }

        .product a:link,
        .product a:visited {
            color: #ececec;
            display: inline-block;
            text-decoration: none;
            background-color: #2c3e50;
            padding: 1.2rem 3rem;
            border-radius: 1rem;
            margin-top: 1rem;
            font-size: 14px;
            transition: all 0.2s;
        }

        .product a:hover {
            transform: scale(1.1);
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

        .search-container {
            display: flex;
            justify-content: flex-start;
            align-items: center;
            width: 80%;
            margin-bottom: 1rem;
            margin-top: 6rem;
        }

        .search-input {
            flex: 1;
            padding: 0.5rem;
            font-size: 1.6rem;
        }

        .search-button {
            padding: 0.5rem 1rem;
            font-size: 1.4rem;
            background-color: #2c3e50;
            color: #ececec;
            border: none;
            border-radius: 1rem;
            margin-left: 1rem;
            cursor: pointer;
            transition: all 0.2s;
        }

        .search-button:hover {
            transform: scale(1.1);
        }

        .description-button {
            padding: 0.5rem 1rem;
            font-size: 1.4rem;
            background-color: #2c3e50;
            color: #ececec;
            border: none;
            border-radius: 1rem;
            margin-left: 1rem;
            cursor: pointer;
            transition: all 0.2s;
        }

        .description-button:hover {
            transform: scale(1.1);
        }

        .categories {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            margin-top: 10px;
        }

        .categories select {
            padding: 10px;
            border: none;
            border-radius: 5px;
            margin-right: 10px;
        }
    </style>
</head>

<body>
    @include('message');
    <div class="top">
        <div class="logo">TECHLAND PRODUCTS</div>
        <div class="Navbar" id="Navbar">
            <a href="{{ route('welcom') }}">Home</a>
            <a href=" {{ route('cart') }}">Cart</a>
            <a href=" {{ route('status') }}">Status</a>
            <a href=" {{ route('about') }}">About Us</a>
            <a href="{{ route('dplogin') }}">Logout</a>
        </div>
    </div>
    <div class="search-container">
        <input type="text" class="search-input" placeholder="Search...">
        <button class="search-button">Search</button>
        <a class="description-button" a href="{{ route('prodf') }}">Discover Product Features</a>
    </div>
    <section class="products">
        <div class="all-products">
            <!-- Product items go here -->
            <div class="all-products">
                @foreach ($allProducts as $allProduct)
                    <div class="product">
						<img src="{{ $allProduct->imageUrl }}" alt="Item Image">
                        <div class="product-info">
                            <h4 class="product-title">{{ $allProduct->item_name }}</h4>
                            <p class="product-price">{{ number_format($allProduct->price) }}</p>
                            <a class="product-btn" href="{{ route('addToCart', $allProduct->id ) }}">ADD TO CART</a>
                        </div>
                    </div>
                @endforeach
            </div>
    </section>
    <script>
        // Get the input field and search button
        const input = document.querySelector('.search-input');
        const searchButton = document.querySelector('.search-button');

        // Add event listener to the search button
        searchButton.addEventListener('click', () => {
            searchProducts(input.value.toLowerCase());
        });

        // Function to search for products based on the search term
        function searchProducts(searchTerm) {
            const products = document.querySelectorAll('.product');
            products.forEach(product => {
                const title = product.querySelector('.product-title').textContent.toLowerCase();
                if (title.includes(searchTerm) || searchTerm === '') {
                    product.style.display = 'flex';
                } else {
                    product.style.display = 'none';
                }
            });
        }
    </script>
</body>

</html>
