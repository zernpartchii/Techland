<!DOCTYPE html>
    <html lang="en">
    <head>
        <link rel="stylesheet" href="index.css">
        <title>Register to Techland</title>
        <style>
            /*Font*/
            @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@500&display=swap');
            * {
                margin: 0;
                padding: 0;
                font-family: 'Poppins', sans-serif;
            }
            body {
                background-image: url("https://image01.realme.net/general/20220524/1653361828080.jpg");
                background-repeat: no-repeat;
                background-size: cover;
            }        
            .container {
                max-width: 800rem;
                margin-top: 5rem;
                padding: 1px;
                position:relative;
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
            section {
                display: flex;
                justify-content: center;
                align-items: center;
                min-height: 100vh;
                width: 100%;
            }
            .form-box{
                position: relative;
                width: 400px;
                height: 450px;
                background: transparent;
                border: 2px solid darkolivegreen;
                border-radius: 20px;
                backdrop-filter: blur(15px);
                display: flex;
                justify-content: center;
                align-items: center;            
            }
            h2{
                font-size: 2em;
                color:black;
                text-align: center;
            }
            .inputbox{
                position: relative;
                margin: 30px 0;
                width: 310px;
                border-bottom: 3px solid green;
            }
            .inputbox label{
                position: absolute;
                top: 50%;
                left: 5px;
                transform: translateY(-50%);
                color:whitesmoke;
                font-size: 1em;
                pointer-events: none;
                transition: .5s;
            }
            input:focus ~ label,
            input:valid ~ label{
                top: -5px;
            }
            .inputbox input {
                width: 100%;
                height: 50px;
                background: transparent;
                border: none;
                outline: none;
                font-size: 1em;
                padding:0 35px 0 5px;
                color: white;
            }
            .inputbox ion-icon{
                position: absolute;
                right: 8px;
                color:green;
                font-size: 1.2em;
                top: 20px;
            }        
            button{
                width: 100%;
                height: 40px;
                border-radius: 40px;
                background:green;
                border: none;
                outline: none;
                cursor: pointer;
                font-size: 1em;
                font-weight: 600;
            }      
            .login-link{
                margin-top: 20px;
                text-align: center;
            }            
            .login-link a{
                text-decoration: none;
                color:black;
                font-weight: 600;
            }            
            .login-link a:hover{
                text-decoration: underline;

            }
            .top {
                font-family:serif;
                display: flex;
                justify-content: space-between;
                height: 50px;
                background-color:darkseagreen;
                align-items: center;
                padding: 0px 30px;
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                z-index: 999;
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
            .text-danger{
                color: red;
            }
            .alert{
                color:blue;
            }
        </style>
    </head>
    <body>
        <div class="top">       
            <div class="Navbar" id="Navbar">
                <a href=" {{ route('ab2') }}">About Us</a>
            </div>
        </div>
        <div class="container">
            <div class="title"><h1>Techland</h1></div>
                <div class="subtitle">Your one-stop shop for all your tech needs</div>
        </div>
        <section>
            <div class="form-box">
                <div class="form-value">
                    <form action = "{{route('registerUser')}}" method = "post">
                        @csrf
                        <h2>Register</h2>
                        <div class="inputbox">
                            <ion-icon name="mail-outline"></ion-icon>                            
                            <input type="fname" id="fname" name="fname" value="{{old('fname')}}">
                            <span class ="text-danger">@error('fname') {{$message}} @enderror</span>
                            <label for="">Fullname</label>
                        </div>
                        <div class="inputbox">
                            <ion-icon name="mail-outline"></ion-icon>
                            <input type="email" id="email" name="email" value="{{old('email')}}">
                            <span class ="text-danger">@error('email') {{$message}} @enderror</span>
                            <label for="">Email</label>
                        </div>
                        <div class="inputbox">
                            <ion-icon name="lock-closed-outline"></ion-icon>
                            <input type="password" id="password" name="password" value="{{old('password')}}">
                            <span class ="text-danger">@error('password') {{$message}} @enderror</span>
                            <label for="">Password</label>
                        </div>                   
                        <button>Register</button>
                        <div class="login-link">
                            @if(Session::has('success'))
                            <div class = "alert alert-success">{{Session::get('success')}}</div>
                            @endif
                            @if(Session::has('fail'))
                            <div class = "alert alert-danger">{{Session::get('fail')}}</div>
                            @endif
                            <p>Already have an account? <a href=" {{ route('dplogin') }}">Login</a></p>
                          
                        </div>
                    </form>
                </div>
            </div>
        </section>
        
    </body>
    <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>
</html>