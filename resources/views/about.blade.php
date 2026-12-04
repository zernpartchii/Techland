<!DOCTYPE html>
<html lang="en">
  <head>
    <link rel="stylesheet" href="index.css">
    <title>Welcome to Techland</title>
    <style>
      *{
        margin: 0;
        padding: 0;
      }
      body {
        font-family: Arial, sans-serif;
        margin: 0;
        padding: 0;
        background-image:url("https://wallpaperaccess.com/full/6544762.jpg");
        background-position:left;
        background-repeat: no-repeat;
        background-size: cover;     
      }
      .container {
        max-width: 800px;
        margin-top: 15rem;
        padding: 50px;
        position:relative;
      }
      .title {
        font-size: 35px;
        font-weight: bold;
        margin-bottom: 20px;
      }
      .subtitle {
        font-size: 18px;
        font-weight: bold;
        text-align: center;
      }
      h1 {
        color:black;
        text-align: center;
      }
      h2 {
        line-height:3.5;
        color:black;
        font-weight: bold;
        font-size: 32px;
      }
      p {
        text-align: justify;
        line-height: 1.5;
        color:black;
        font-weight: bold;
        font-size: 22px;
      }
      ul {
        padding-left: 20px;
        color:black;
        font-weight: bold;
        font-size: 22px;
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
        <a href="{{ route('welcom') }}">Home</a>
        <a href=" {{ route('product') }}">Products</a>
        <a href=" {{ route('cart') }}">Cart</a>
        <a href=" {{ route('status') }}">Status</a>
        <a href=" {{ route('about') }}">About Us</a>
        <a href=" {{ route('dplogin') }}">Logout</a>
      </div>
    </div>
    <div class="container">
      <div class="title"><h1>Welcome to Techland</h1></div>
      <div class="subtitle">Your premier destination for all your smartphone needs in the Philippines.</div>

      <h2>Our Mission</h2>
      <p>At Techland, our mission is to empower individuals in the Philippines with the latest smartphone technology, offering a 
          seamless shopping experience. We strive to provide a diverse range of high-quality smartphones at competitive prices, ensuring that our customers stay connected and ahead in an ever-evolving digital world.</p>
      
      <h2>Our Vision</h2>
      <p>Our vision at Techland is to become the leading online destination for smartphone enthusiasts in the Philippines, known for our exceptional product selection, trusted expertise, and commitment to customer satisfaction. We aim to create a tech-savvy community where individuals in the Philippines can find their perfect smartphone, unlock its full potential, and enhance their digital lifestyles.</p>
      
      <h2>What Sets Us Apart</h2>
      <ul>
        <li>Diverse range of high-quality smartphones from renowned brands available in the Philippine market.</li>
        <li>Competitive pricing to provide great value for your money.</li>
        <li>Secure and convenient shopping experience with various payment options and reliable delivery.</li>
      </ul>
      
      <h2>Our Commitment</h2>
      <p>At Techland, we are dedicated to providing the best possible experience for our customers in the Philippines. We pride ourselves on our commitment to quality and customer satisfaction. Whether you're a tech enthusiast, a professional, or a casual user, Techland is here to meet your smartphone needs within the Philippines.</p>
      
      <h2>Contact Us</h2>
      <p>If you have any questions or need assistance, please don't hesitate to <a href="contact.html">contact us</a>. We are here to help!</p>
    </div>
  </body>
</html>
