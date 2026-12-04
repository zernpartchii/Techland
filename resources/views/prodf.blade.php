<!DOCTYPE html>
<html lang="en">
<head>
  <link rel="stylesheet" href="index.css">
    <title>Techland Product Details</title>
    <style>
        * {
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-image:url("https://i.ytimg.com/vi/R9mXtzn8meE/maxresdefault.jpg");
            background-size: cover;
            background-position: right;
            background-repeat: no-repeat;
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

        /* Product Details Styles */

        .product-details-container {
            margin-top: 120px;
            margin-left: 120px;
            display: flex;
            flex-direction: column;
            align-items: right;
        }

        .product {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
            width: 100%;
            max-width: 800px;
        }

        .product-image {
            width: 60%;
            margin-right: 30px;
        }

        .product-image img {
            width: 100%;
        }

        .product-info {
            width: 60%;
        }

        .product-name {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .product-price {
            font-size: 18px;
            margin-bottom: 10px;
        }

        .product-phone-info {
            font-size: 16px;
            margin-bottom: 10px;
        }

        .product-features {
            font-size: 16px;
            margin-bottom: 10px;
            text-align: justify;
        }
    </style>
</head>

<body>
    <div class="top">
        <div class="logo">TECHLAND</div>
        <div class="Navbar" id="Navbar">
            <a href="{{ route('welcom') }}">Home</a>
            <a href="{{ route('product') }}">Products</a>
            <a href=" {{ route('cart') }}">Cart</a>
            <a href=" {{ route('checkout') }}">Checkout</a>
            <a href=" {{ route('status') }}">Status</a>
            <a href="{{route('about') }}">About Us</a>
            <a href="{{ route('dplogin') }}">Logout</a>
        </div>
    </div>

    <div class="product-details-container">

    <!-- Asus ZenFone 6 Edition 30 -->
    <div class="product">
        <div class="product-image">
            <img src="https://dlcdnwebimgs.asus.com/gain/6a8a67be-5ad9-4e95-807a-695b90297c02/" alt="Asus ZenFone 6 Edition 30">
        </div>
        <div class="product-info">
            <div class="product-name">Asus ZenFone 6 Edition 30</div>
            <div class="product-price">11999</div>
            <div class="product-phone-info">
                RAM: 8GB | ROM: 128GB | Storage: 256GB | Camera: 48MP
            </div>
            <div class="product-features">
               Powerful performance: Equipped with a high-end processor, the Asus ZenFone 6 Edition 30 delivers seamless multitasking and smooth performance, allowing you to run demanding apps and games effortlessly.
Flip camera innovation: The innovative flip camera system eliminates the need for a front-facing camera notch, providing an uninterrupted, edge-to-edge display. Capture stunning photos and selfies with the high-resolution flip camera.
Immersive display: The ZenFone 6 Edition 30 features a large, immersive display with vivid colors and sharp details, offering an exceptional viewing experience for movies, games, and browsing.
            </div>
        </div>
    </div>

    <!-- OPPO A7 -->
    <div class="product">
        <div class="product-image">
            <img src="https://assorted.downloads.oppo.com/static/assets/images/products/a7/sec1-22e46dfaf4e92db9189dcfa3b2628e85b63fc6c1.jpg" alt="OPPO A7">
        </div>
        <div class="product-info">
            <div class="product-name">OPPO A7</div>
            <div class="product-price">7890</div>
            <div class="product-phone-info">
                RAM: 4GB | ROM: 64GB | Storage: 128GB | Camera: 13MP
            </div>
            <div class="product-features">
            Large display: The OPPO A7 boasts a spacious display with vibrant colors, allowing you to enjoy your favorite multimedia content with clarity and immersive visuals.
Long-lasting battery: With a high-capacity battery, the OPPO A7 offers extended usage time, ensuring you can stay connected and entertained throughout the day without worrying about running out of power.
Dual rear cameras: Capture memorable moments in detail with the dual rear camera setup of the OPPO A7. Take stunning photos and add artistic effects with ease.

            </div>
        </div>
    </div>

    <!-- OPPO Reno6 5G -->
    <div class="product">
        <div class="product-image">
            <img src="https://www.oppo.com/content/dam/oppo/common/mkt/v2-2/reno6-5g-oversea/listpage/Phone-list-product-list-Aurora-427-x-600.png" alt="OPPO Reno6 5G">
        </div>
        <div class="product-info">
            <div class="product-name">OPPO Reno6 5G</div>
            <div class="product-price">5999</div>
            <div class="product-phone-info">
                RAM: 8GB | ROM: 128GB | Storage: 256GB | Camera: 64MP
            </div>
            <div class="product-features">
            5G connectivity: Experience lightning-fast internet speeds and seamless browsing, streaming, and downloading with the OPPO Reno6 5G, thanks to its 5G connectivity capability.
Sleek and stylish design: The OPPO Reno6 5G features a sleek and stylish design that stands out, making a fashion statement while offering a comfortable grip.
High-resolution cameras: With high-resolution cameras and advanced photography features, such as AI scene recognition and night mode, the OPPO Reno6 5G ensures you can capture stunning photos in any lighting condition.
            </div>
        </div>
    </div>

    <!-- Asus ROG Phone ZS600KL -->
    <div class="product">
        <div class="product-image">
            <img src="https://fdn2.mobgsm.com/vv/pics/asus/asus-rog-phone-3.jpg" alt="Asus ROG Phone ZS600KL">
        </div>
        <div class="product-info">
            <div class="product-name">Asus ROG Phone ZS600KL</div>
            <div class="product-price">13000</div>
            <div class="product-phone-info">
                RAM: 12GB | ROM: 256GB | Storage: 512GB | Camera: 64MP
            </div>
            <div class="product-features">
            Designed for gaming enthusiasts: The Asus ROG Phone ZS600KL is specifically designed for gaming enthusiasts, offering powerful hardware and optimized software for a smooth gaming experience.
Ultra-smooth display: The high-refresh-rate display of the ROG Phone ZS600KL ensures ultra-smooth visuals, reducing motion blur and enhancing the gaming experience.
Advanced cooling system: Prevent overheating during intense gaming sessions with the advanced cooling system of the ROG Phone ZS600KL, allowing you to play games for longer periods without performance degradation.
            </div>
        </div>
    </div>

    <!-- iPhone X 64GB -->
    <div class="product">
        <div class="product-image">
            <img src="https://d1eh9yux7w8iql.cloudfront.net/product_images/36833_4776bbd6-9959-4ea1-85e1-3214d47d481f.jpg" alt="iPhone X 64GB">
        </div>
        <div class="product-info">
            <div class="product-name">iPhone X 64GB</div>
            <div class="product-price">15000</div>
            <div class="product-phone-info">
                RAM: 3GB | ROM: 64GB | Storage: 64GB | Camera: 12MP
            </div>
            <div class="product-features">
            Premium build quality and sleek design: The iPhone X 64GB features a premium build quality with a sleek design, combining glass and stainless steel for a sophisticated and elegant look.
Advanced Face ID: Unlock your iPhone X 64GB securely and conveniently with the advanced Face ID facial recognition technology, ensuring your device and data remain protected.
High-quality camera: Capture stunning photos with the high-quality camera of the iPhone X 64GB. Take advantage of the portrait mode, optical image stabilization, and advanced photo features for professional-looking results.
            </div>
        </div>
    </div>

    <!-- iPhone 12 -->
    <div class="product">
        <div class="product-image">
            <img src="https://smart.com.ph/Postpaid/images/default-source/iphone12/reg-1.png" alt="iPhone 12">
        </div>
        <div class="product-info">
            <div class="product-name">iPhone 12</div>
            <div class="product-price">18500</div>
            <div class="product-phone-info">
                RAM: 4GB | ROM: 128GB | Storage: 256GB | Camera: 12MP
            </div>
            <div class="product-features">
            Fast and powerful A14 Bionic chip: The iPhone 12 is equipped with the A14 Bionic chip, delivering blazing-fast performance and efficient power management, ensuring smooth multitasking, gaming, and app usage.
Super Retina XDR display: Enjoy a stunning visual experience with the Super Retina XDR display of the iPhone 12, featuring vibrant colors, deep blacks, and high brightness for exceptional clarity.
5G capability: Experience the power of 5G connectivity with the iPhone 12, enabling faster download and upload speeds, smoother streaming, and lag-free online gaming.
            </div>
        </div>
    </div>

    <!-- Samsung Galaxy A54 5G -->
    <div class="product">
        <div class="product-image">
            <img src="https://img.us.news.samsung.com/us/wp-content/uploads/2023/03/14124128/SM-A546_Galaxy-A54-5G_Awesome-Violet_Front.png" alt="Samsung Galaxy A54 5G">
        </div>
        <div class="product-info">
            <div class="product-name">Samsung Galaxy A54 5G</div>
            <div class="product-price">6950</div>
            <div class="product-phone-info">
                RAM: 6GB | ROM: 128GB | Storage: 256GB | Camera: 48MP
            </div>
            <div class="product-features">
            5G connectivity: Experience the speed and reliability of 5G connectivity with the Samsung Galaxy A54 5G, allowing you to browse, stream, and download content at incredibly fast speeds.
Versatile quad-camera system: Capture stunning photos and videos from different perspectives with the versatile quad-camera system of the Galaxy A54 5G. Take advantage of various camera modes and features to enhance your photography skills.
Long-lasting battery: The Galaxy A54 5G is equipped with a long-lasting battery that provides all-day usage, allowing you to stay connected and productive without worrying about running out of power.
            </div>
        </div>
    </div>

    <!-- Samsung Galaxy Flip4 -->
    <div class="product">
        <div class="product-image">
            <img src="https://images.samsung.com/is/image/samsung/assets/ph/explore/entertainment/galaxy-z-flip4-new-flip-phone-2022/galaxy-z-flip4_banner_introduction_s.jpg" alt="Samsung Galaxy Flip4">
        </div>
        <div class="product-info">
            <div class="product-name">Samsung Galaxy Flip4</div>
            <div class="product-price">25000</div>
            <div class="product-phone-info">
                RAM: 8GB | ROM: 256GB | Storage: 512GB | Camera: 108MP
            </div>
            <div class="product-features">
            Innovative folding design: The Samsung Galaxy Flip4 features an innovative folding design that combines the convenience of a compact smartphone and the functionality of a larger screen, providing a unique and immersive user experience.
Ultra-thin glass display: The Galaxy Flip4's ultra-thin glass display offers durability and a premium look while delivering vibrant colors and sharp visuals.
Flex mode: With the Flex mode feature, you can use the Galaxy Flip4 at different angles, making it ideal for multitasking, video calls, and hands-free media consumption.
        </div>
    </div>
</div>

<!-- Infinix Hot 30i -->
<div class="product">
    <div class="product-image">
        <img src="https://www.pinoytechnoguide.com/wp-content/uploads/2023/04/Infinix-Hot-30i.jpg" alt="Infinix Hot 30i">
    </div>
    <div class="product-info">
        <div class="product-name">Infinix Hot 30i</div>
        <div class="product-price">12990</div>
        <div class="product-phone-info">
            RAM: 2GB | ROM: 32GB | Storage: 64GB | Camera: 13MP
        </div>
        <div class="product-features">
        Large display with slim bezels: The Infinix Hot 30i boasts a large display with slim bezels, maximizing the screen-to-body ratio and providing an immersive viewing experience for movies, games, and browsing.
Powerful performance: Equipped with a capable processor and ample RAM, the Infinix Hot 30i delivers smooth performance, allowing you to run multiple apps and games simultaneously without lag.
AI-enhanced camera: Capture stunning photos with the AI-enhanced camera of the Hot 30i. Benefit from intelligent scene recognition and enhancement features to optimize your photography.
        </div>
    </div>
</div>

<!-- Infinix Hot 10 Lite -->
<div class="product">
    <div class="product-image">
        <img src="https://cdn1.smartprix.com/rx-iSjl4rGR9-w1200-h1200/Sjl4rGR9.jpg" alt="Infinix Hot 10 Lite">
    </div>
    <div class="product-info">
        <div class="product-name">Infinix Hot 10 Lite</div>
        <div class="product-price">8790</div>
        <div class="product-phone-info">
            RAM: 2GB | ROM: 32GB | Storage: 64GB | Camera: 13MP
        </div>
        <div class="product-features">
        Big battery capacity: The Infinix Hot 10 Lite comes with a large battery capacity, ensuring extended usage time, so you can stay connected and entertained throughout the day without worrying about recharging frequently.
Immersive display: Enjoy a vivid and immersive viewing experience with the Hot 10 Lite's large display, offering vibrant colors and sharp details for an enhanced multimedia experience.
Dual SIM capability: The Hot 10 Lite supports dual SIM cards, allowing you to easily manage personal and work contacts in one device, providing convenience and flexibility.
        </div>
    </div>
</div>

<!-- Realme 11 -->
<div class="product">
    <div class="product-image">
        <img src="https://cdn1.smartprix.com/rx-ilGShkzSl-w1200-h1200/lGShkzSl.jpg" alt="Realme 11">
    </div>
    <div class="product-info">
        <div class="product-name">Realme 11</div>
        <div class="product-price">16000</div>
        <div class="product-phone-info">
            RAM: 6GB | ROM: 128GB | Storage: 256GB | Camera: 64MP
        </div>
        <div class="product-features">
        Big battery capacity: The Infinix Hot 10 Lite comes with a large battery capacity, ensuring extended usage time, so you can stay connected and entertained throughout the day without worrying about recharging frequently.
Immersive display: Enjoy a vivid and immersive viewing experience with the Hot 10 Lite's large display, offering vibrant colors and sharp details for an enhanced multimedia experience.
Dual SIM capability: The Hot 10 Lite supports dual SIM cards, allowing you to easily manage personal and work contacts in one device, providing convenience and flexibility.
        </div>
    </div>
</div>

<!-- vivo V27 -->
<div class="product">
    <div class="product-image">
        <img src="https://asia-exstatic-vivofs.vivo.com/PSee2l50xoirPK7y/1677055992779/bd5979b2c8afc4131fa265fcbbe12de8.png" alt="vivo V27">
    </div>
    <div class="product-info">
        <div class="product-name">vivo V27</div>
        <div class="product-price">11000</div>
        <div class="product-phone-info">
            RAM: 6GB | ROM: 128GB | Storage: 256GB | Camera: 64MP
        </div>
        <div class="product-features">
        Slim and lightweight design: The vivo V27 features a slim and lightweight design, making it comfortable to hold and easy to carry, ensuring convenience for your everyday use.
Impressive selfie camera: Take striking selfies with the vivo V27's high-resolution front camera, which offers advanced features such as AI beauty mode and portrait enhancements for stunning self-portraits.
Ample storage capacity: With generous storage capacity, the vivo V27 provides ample space for your apps, photos, videos, and files, allowing you to store all your important content in one device.
        </div>
    </div>
</div>






</body>
</html>