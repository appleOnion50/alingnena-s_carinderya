<!DOCTYPE html>
<html lang="en">
    <head>
        <title>Register</title>

        <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Arial, sans-serif;
        }

        body{
            background:#dfe9cf;
            height: 100vh;
            overflow: hidden; 
            display:flex;
            justify-content:center;
            align-items:center;
            padding:20px;
        }

        .container{
            width:100%;
            max-width:1200px; 
            max-height: calc(100vh - 40px); 
            display:flex;
            gap:40px;
            align-items:center;
        }

        .image-section{
            flex:1;
            max-height: 100%;
            display: flex;
            align-items: center;
        }

        .image-section img{
            width:100%;
            height: auto;
            max-height: calc(100vh - 80px);
            object-fit: cover;
            border-radius:25px;
            display:block;
        }

        .form-section{
            flex:1;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .title{
            text-align:center;
            color:#ff731d;
            font-size:40px; 
            font-weight:900;
            margin-bottom:15px;
        }

        .card{
            background:#efb48f;
            border-radius:30px;
            padding:25px 35px; 
            box-shadow:15px 15px 20px rgba(0,0,0,.18);
        }

        .form-group{
            margin-bottom:12px; 
        }

        .alert {
            background: #f8d7da;
            color: #721c24;
            padding: 10px;
            border-radius: 10px;
            margin-bottom: 15px;
            font-size: 14px;
        }

        label{
            display:block;
            color:#ff731d;
            font-size:16px; 
            font-weight:700;
            margin-bottom:6px;
        }

        input{
            width:100%;
            height:42px;
            border:none;
            border-radius:14px;
            background:#f4ece5;
            padding:0 15px;
            font-size:15px;
        }

        input:focus{
            outline:none;
        }

        small {
            display: block;
            font-size: 11px;
            color: #555;
            margin-top: 4px;
            line-height: 1.2;
        }

        .btn{
            width:100%;
            margin-top:10px;
            border:none;
            background:#ff741a;
            color:#fff;
            font-size:18px;
            font-weight:700;
            padding:12px;
            border-radius:40px;
            cursor:pointer;
        }

        .btn:hover{
            opacity:.9;
        }

        .bottom-text{
            text-align:center;
            margin-top:20px;
            font-size:16px;
            font-weight:600;
        }

        .bottom-text a{
            text-decoration:none;
            color:#5f7755;
            font-weight:700;
        }

        @media(max-width:991px){
            body {
                height: auto;
                overflow: auto; 
            }

            .container{
                flex-direction:column;
                max-height: none;
            }

            .title{
                font-size:36px;
            }
            
            .image-section img {
                max-height: 300px; 
            }
        }
        </style>
    </head>
    
    <body>

    <div class="container">

        <div class="image-section">
            <img src="{{ asset('images/auth/adobo.avif') }}" alt="Food">
        </div>

        <div class="form-section">

            <h1 class="title">REGISTER</h1>

            <div class="card">

                @if(session('error'))
                    <div class="alert">
                        {{ session('error') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert">
                        @foreach($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <form action="{{ route('register.submit') }}" method="POST">
                    @csrf

                    <div class="form-group">
                        <label>Full Name</label>
                        <input type="text" name="name" placeholder="Enter your full name" value="{{ old('name') }}" required>
                    </div>

                    <div class="form-group">
                        <label>Email Address</label>
                        <input type="email" name="email" placeholder="Enter your email" value="{{ old('email') }}" required>
                    </div>

                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="password" placeholder="Example: Kainan2026" required>
                        <small> Password must contain: 1 uppercase letter, 1 lowercase letter, 1 number, and be at least 6 characters long.</small>
                    </div>

                    <div class="form-group">
                        <label>Confirm Password</label>
                        <input type="password" name="password_confirmation" placeholder="Confirm your password" required>
                    </div>

                    <button type="submit" class="btn">
                        Create Account
                    </button>

                </form>

            </div>

            <div class="bottom-text">
                Already have an account?
                <a href="{{ route('login') }}">
                    Sign in
                </a>
            </div>

        </div>

    </div>

    </body>
</html>
