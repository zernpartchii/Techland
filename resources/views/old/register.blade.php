<!DOCTYPE html>
<html>
    <head>
        <style>
        </style>
    </head>
    <body>
        <div>
            <h1>REGISTRATION FORM</h1>
            <form action ="{{route('registervalidate')}}" method = "POST">
                @csrf
                <label for="firstname">First Name: </label>
                <input type="text" class = "form-control" name="firstname" id = "firstname"></input><br>
                @if($errors->has('firstname'))
                
                <span class = "text-danger">{{$errors->first('firstname')}}</span>
                @endif
                <br>
                <label for="middlename">Middle Name: </label>
                <input type="text" class = "form-control" name="middlename" id = "middlename"></input><br>
                @if($errors->has('middlename'))
               
                <span class = "text-danger">{{$errors->first('middlename')}}</span>
                @endif
                <br>
                <label for="lastname">Last Name: </label>
                <input type="text" class = "form-control" name="lastname" id = "lastname"></input><br> 
                @if($errors->has('lastname'))
               
                <span class = "text-danger">{{$errors->first('lastname')}}</span>
                @endif
                <br>
                <label for="email">Email: </label>
                <input type="text" class = "form-control" name="email" id = "email"></input><br>
                @if($errors->has('email'))
                
                <span class = "text-danger">{{$errors->first('email')}}</span>
                @endif
                <br>
                <label for="password">Password: </label>
                <input type="password" class = "form-control" name="password" id = "password"></input><br>
                @if($errors->has('password'))
                
                <span class = "text-danger">{{$errors->first('password')}}</span>
                @endif
                <br>
                <a href ="{{route('login')}}">
                    <button>Log-in</button>
                </a>
                <a href ="{{route('login')}}">
                    <button>Register</button>
                </a>
            </form>
        </div>
    </body>
</html>