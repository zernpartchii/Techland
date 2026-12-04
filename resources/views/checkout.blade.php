<!DOCTYPE html>
<html lang="en">

<head>
    <link href="//maxcdn.bootstrapcdn.com/bootstrap/4.1.1/css/bootstrap.min.css" rel="stylesheet" id="bootstrap-css">
    <script src="//maxcdn.bootstrapcdn.com/bootstrap/4.1.1/js/bootstrap.min.js"></script>
    <script src="//cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
    <!------ Include the above in your HEAD tag ---------->

    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Techland Checkout</title>


    <style>
        * {
            margin: 0;
            padding: 0;
            font-family: Arial, Helvetica, sans-serif;
            box-sizing: border-box;
            transition: 0.5s;
        }



        body {
            height: 100vh;
            width: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
            padding: 0 20%;
        }

        .form-title {
            font-size: 36px;
            margin-bottom: 2.5rem;
            font-weight: 500;
            opacity: 0.8;
        }

        .checkout-form {
            display: flex;
            justify-content: center;
            align-items: flex-start;
            flex-direction: column;
            width: 100%;
        }

        .input-line {
            display: flex;
            justify-content: center;
            align-items: flex-start;
            flex-direction: column;
            margin-bottom: 2rem;
            width: 100%;
        }

        label {
            font-size: 16px;
            color: grey;
            margin-bottom: 0.5rem;
        }

        input[type="text"] {
            width: 100%;
            height: 40px;
            padding: 0 10px;
            background-color: #f2f2f2;
            border-radius: 5px;
            border: none;
            font-size: 18px;
        }

        input[type="text"]::placeholder {
            font-size: 14px;
            color: #b9b9b9;
        }

        .input-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            width: 100%;
        }

        .input-container .input-line {
            width: 48%;
        }

        input[type="button"] {
            background-color: rgb(0, 132, 255);
            color: white;
            font-weight: 500;
            font-size: 18px;
            height: 50px;
            padding: 0 30px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        input[type="button"]:hover {
            background-color: rgb(4, 88, 167);
        }


        .container {
            max-width: 800rem;
            margin-top: 43rem;
            padding: 1px;
            position: relative;
            text-align: center;

        }


        .title {
            font-size: 45px;
            font-weight: bold;

        }

        .subtitle {
            font-size: 18px;
            font-weight: bold;
            text-align: center;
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

        .form-container {
            width: 60%;
            margin-top: 6rem;
            display: flex;
            justify-content: flex-start;
            align-items: flex-start;
            flex-direction: column;
        }

        .cart-totals {
            margin-top: 2rem;
            padding: 1rem;
            background-color: #f2f2f2;
            border-radius: 5px;
            width: 100%;
            /* Set the width to 100% to match the form-container */
            box-sizing: border-box;
            /* Include padding within the width calculation */


        }

        .confirm-purchase {
            display: flex;
            justify-content: center;
            margin-top: 2rem;
            margin-bottom: 2rem;
        }

        .confirm-purchase input[type="button"] {
            margin: 0 auto;
            background-color: darkseagreen;
            color: black;

        }





        .cart-totals h3 {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 1rem;
        }

        .subtotal,
        .total {
            display: flex;
            justify-content: space-between;
            margin-bottom: 0.5rem;
            width: 100%;
            /* Set the width to 100% for the flex container */
        }

        .subtotal span,
        .total span {
            font-weight: bold;
        }

        .subtotal span:first-child,
        .total span:first-child {
            margin-right: 1rem;
        }

        /* Modal styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 1;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0, 0, 0, 0.5);
        }

        .modal-content {
            background-color: #fefefe;
            margin: 15% auto;
            padding: 20px;
            border: 1px solid #888;
            width: 80%;
            max-width: 400px;
        }

        .close {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
        }

        .close:hover,
        .close:focus {
            color: black;
            text-decoration: none;
            cursor: pointer;
        }

        h2 {
            font-size: 24px;
            margin-bottom: 10px;
        }

        p {
            font-size: 16px;
            margin-bottom: 20px;
        }

        .modal-button {
            text-align: center;
        }

        #okayBtn {
            background-color: darkseagreen;
            color: black;
            padding: 10px 20px;
            font-size: 18px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        #okayBtn:hover {
            background-color: #0084ff;
            color: white;
        }


        /* Add the following styles to your existing CSS styles */

        .error {
            color: red;
            font-size: 14px;
            margin-top: 5px;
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
            <a href=" {{ route('checkout') }}">Checkout</a>
            <a href=" {{ route('status') }}">Status</a>
            <a href=" {{ route('about') }}">About Us</a>
            <a href=" {{ route('dplogin') }}">Logout</a>
        </div>
    </div>

    <div class="container">
        <div class="title">
            <h1>Techland</h1>
        </div>
        <div class="subtitle">Checkout</div>
    </div>

    <div class="form-container">
        <h2 class="form-title">Payment Details</h2>
        <form action="{{ route('purchase') }}" onsubmit="return confirm('Are you sure you want to confirm purchase?')"
            class="checkout-form" method="POST">
            @csrf
            <div class="input-line">
                <label for="name">Name</label>
                <input type="text" id="name" name="name" required placeholder="Your name and surname"
                    onchange="updatePaymentSummary()">
            </div>

            <div class="input-line">
                <label for="name">Address</label>
                <input type="text" id="address" name="address" required placeholder="Your current Address"
                    onchange="updatePaymentSummary()">
            </div>

            <div class="input-line">
                <label for="name">Landmark</label>
                <input type="text" id="landmark" name="landmark" required placeholder="Landmark"
                    onchange="updatePaymentSummary()">
            </div>

            <div class="input-line">
                <label for="name">Email</label>
                <input type="text" id="email" name="email" required placeholder="Email"
                    onchange="updatePaymentSummary()">
            </div>
            <div class="input-line">
                <label for="name">Contact number</label>
                <input type="text" id="contact" name="contact" required placeholder="09102222101"
                    onchange="updatePaymentSummary()">
            </div>

            <div class="input-line">
                <label for="name">Payment Method</label>
                <input type="text" id="payment" name="payment" required placeholder="Please type Cash on Delivery"
                    onchange="updatePaymentSummary()">
            </div>

            <div class="input-line">
                <label for="name">Logistics</label>
                <input type="text" id="logistics" name="logistics" required placeholder="Please type J&t Express"
                    onchange="updatePaymentSummary()">
            </div>


            <div class="cart-totals">
                <h3>Cart Totals</h3>
                <div class="subtotal">
                    <span>Subtotal:</span>
                    @foreach ($totals as $total)
                        <span>{{ number_format($total->total) }}</span>
                        <input type="hidden" value="{{ $total->total }}" name="subTotal">
                    @endforeach
                </div>
                <div class="total">
                    <span>Total Payment:</span>
                    @foreach ($totals as $total)
                        <span>{{ number_format($total->total) }}</span>
                        <input type="hidden" value="{{ $total->total }}" name="total">
                    @endforeach
                </div>
            </div>
            <div class="cart-totals">
                <h2>Your Payment Details Summary</h2>
                <p>Details Summary:</p>
                <p>Name: <span id="summary-name"></span></p>
                <p>Address: <span id="summary-address"></span></p>
                <p>Landmark: <span id="summary-landmark"></span></p>
                <p>Email: <span id="summary-email"></span></p>
                <p>Contact: <span id="summary-contact"></span></p>
                <p>Payment Method: <span id="summary-payment"></span></p>
                <p>Logistics: <span id="summary-logistics"></span></p>
            </div>
            <div class="confirm-purchase">
                <input type="submit" value="Confirm purchase" class="btn btn-secondary">
            </div>
        </form>
    </div>

    <div class="modal" id="myModal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <h2>Awesome!</h2>
            <p>You've successfully purchased a smartphone from Techland.</p>
            <div class="modal-button">
                <button id="okayBtn">Okay</button>
            </div>
        </div>
    </div>




    <script>
        function updatePaymentSummary() {
            // Retrieve user input values
            var name = document.getElementById("name").value;
            var address = document.getElementById("address").value;
            var landmark = document.getElementById("landmark").value;
            var email = document.getElementById("email").value;
            var contact = document.getElementById("contact").value;
            var payment = document.getElementById("payment").value;
            var logistics = document.getElementById("logistics").value;

            // Update the payment details summary
            document.getElementById("summary-name").textContent = name;
            document.getElementById("summary-address").textContent = address;
            document.getElementById("summary-landmark").textContent = landmark;
            document.getElementById("summary-email").textContent = email;
            document.getElementById("summary-contact").textContent = contact;
            document.getElementById("summary-payment").textContent = payment;
            document.getElementById("summary-logistics").textContent = logistics;
        }

        // Move this code inside the script.js file

        // Get the modal element
        var modal = document.getElementById("myModal");

        // Get the button that opens the modal
        var confirmBtn = document.querySelector(".confirm-purchase input[type='button']");

        // Get the <span> element that closes the modal
        var closeBtn = document.querySelector(".modal .close");

        // Function to open the modal
        function openModal() {
            modal.style.display = "block";
        }

        // Function to close the modal
        function closeModal() {
            modal.style.display = "none";
        }

        // Event listener for the confirm button
        confirmBtn.addEventListener("click", function() {
            // Check if all payment details are filled
            var nameInput = document.getElementById("name");
            var addressInput = document.getElementById("address");
            var landmarkInput = document.getElementById("landmark");
            var emailInput = document.getElementById("email");
            var contactInput = document.getElementById("contact");
            var paymentInput = document.getElementById("payment");
            var logisticsInput = document.getElementById("logistics");

            if (
                nameInput.value === "" ||
                addressInput.value === "" ||
                landmarkInput.value === "" ||
                emailInput.value === "" ||
                contactInput.value === "" ||
                paymentInput.value === "" ||
                logisticsInput.value === ""

            ) {
                // If any input is empty, show error message and return
                alert("Please fill out all the payment details.");
                return;
            }

            // If all payment details are filled, open the modal
            openModal();
        });

        // Event listener for the close button
        closeBtn.addEventListener("click", closeModal);

        // Event listener for the okay button
        var okayBtn = document.getElementById("okayBtn");
        okayBtn.addEventListener("click", closeModal);


        // Function to clear input fields
        function clearInputFields() {
            document.getElementById("name").value = "";
            document.getElementById("address").value = "";
            document.getElementById("landmark").value = "";
            document.getElementById("email").value = "";
            document.getElementById("contact").value = "";
            document.getElementById("payment").value = "";
            document.getElementById("logistics").value = "";
        }

        // Event listener for the okay button in the modal
        var okayBtn = document.getElementById("okayBtn");
        okayBtn.addEventListener("click", function() {
            closeModal();
            clearInputFields();
        });
    </script>


    <!-- Add the JavaScript code at the end of the body tag -->
    <script src="script.js"></script>



</body>

</html>
