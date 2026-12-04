<!DOCTYPE html>
<html>
    <head>
        <style>
        </style>
    </head>
    <body>
        <div>
            <h1>LOGIN FORM</h1>
            <form action ="{{route('loginvalidate')}}" method = "POST"> 
                @csrf   
                <label for="email">Email: </label>
                <input type="text" class="email" name="email" id = "email"></input><br>
                @if($errors->has('email'))
                
                <span class = "text-danger">{{$errors->first('email')}}</span>
                @endif
                <br>
                <label for="password">Password: </label>
                <input type="password" class="email" name="password" id = "password"></input><br>
                @if($errors->has('password'))
                
                <span class = "text-danger">{{$errors->first('password')}}</span>
                @endif
                <br>
                @if ($errors->has('all'))
                <br>
                <span class = "text-danger">{{$errors->first('all')}}</span>
                @endif
                <br>
                <a href ="{{route('home')}}">
                    <button>Log-in</button> 
                </a>
                <a href ="{{route('register')}}">
                    <button>Register</button>
                </a>
            </form>
        </div>
    </body>
</html>