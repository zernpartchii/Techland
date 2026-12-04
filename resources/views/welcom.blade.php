<!DOCTYPE html>
<html lang="en">
<head>
  <link rel="stylesheet" href="index.css">
    <title>Welcome to Techland</title>
    <style>
        * {
            margin: 0;
            padding: 0;
        }

        body {
            background-image:url("https://fscl01.fonpit.de/userfiles/7687254/image/PhonesChristmas.jpg");
            background-repeat: no-repeat;
            background-size: cover;
            background-position: center;
        }

        .container {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: 150vh;
            color: rgb(10, 10, 10);
            text-align: center;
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
            font-family:Verdana;
            display: flex;
            justify-content: space-between;
            height: 60px;
            background-color:darkseagreen;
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
    <div class="top">
        <div class="logo">TECHLAND</div>
        <div class="Navbar" id="Navbar">
            <a href=" {{ route('product') }}">Products</a>
            <a href=" {{ route('cart') }}">Cart</a>
            <a href=" {{ route('status') }}">Status</a>
            <a href=" {{ route('about') }}">About Us</a>
            <a href=" {{ route('dplogin') }}">Logout</a>
        </div>
    </div>

    <div class="container">
        <div class="title"><h1>Welcome to Techland</h1></div>
        <div class="subtitle">Your one-stop shop for all your tech needs</div>
    </div>

  

  
</body>
</html>

