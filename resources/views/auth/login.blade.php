<!DOCTYPE html>
<html lang="en">
    <head>
        <title>Aling Nena's Carinderia</title>

        <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family: Arial, sans-serif;
        }

        body{
            background:#dfe9cf;
            height:100vh;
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

        .subtitle{
            text-align:center;
            color:#ff6f1d;
            font-size:24px; 
            font-weight:bold;
        }

        .title{
            text-align:center;
            color:#00b74f;
            font-size:54px;
            font-weight:900;
            margin-bottom:20px;
        }

        .login-card{
            background:#efb48f;
            padding:30px 40px; 
            border-radius:30px;
            box-shadow:15px 15px 20px rgba(0,0,0,.15);
        }

        .form-group{
            margin-bottom:15px; 
        }

        .alert {
            background: #f8d7da;
            color: #721c24;
            padding: 10px;
            border-radius: 12px;
            margin-bottom: 15px;
            font-size: 14px;
            text-align: center;
        }
        .alert.success {
            background: #d4edda;
            color: #155724;
        }

        label{
            display:block;
            color:#ff6f1d;
            font-size:18px; 
            font-weight:bold;
            margin-bottom:8px;
        }

        input{
            width:100%;
            height:46px; 
            border:none;
            border-radius:15px;
            background:#f5eee6;
            padding:0 15px;
            font-size:16px;
        }

        input:focus{
            outline:none;
        }

        .forgot{
            text-align:right;
            margin-bottom:20px;
        }

        .forgot a{
            text-decoration:none;
            color:black;
            font-weight:600;
            font-size:14px;
        }

        .btn-login{
            width:100%;
            background:#2f821d;
            color:white;
            border:none;
            padding:14px;
            border-radius:50px;
            font-size:18px;
            font-weight:bold;
            cursor:pointer;
        }

        .btn-login:hover{
            background:#256816;
        }

        .register{
            text-align:center;
            margin-top:20px;
            font-size:16px; 
            font-weight:600;
        }

        .register a{
            color:#6b7f5c;
            text-decoration:none;
            font-weight:bold;
        }

        @media(max-width:850px){
            body {
                height: auto;
                overflow: auto; 
            }

            .container{
                flex-direction:column;
                max-height: none;
            }

            .title{
                font-size:42px;
            }

            .subtitle{
                font-size:20px;
            }

            .image-section img {
                max-height: 250px;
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

            <h2 class="subtitle">Aling Nena's</h2>
            <h1 class="title">CARINDERIA</h1>

            @if(session('error'))
                <div class="alert">
                    {{ session('error') }}
                </div>
            @endif

            @if(session('success'))
                <div class="alert success">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert">
                    @foreach($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <div class="login-card">

                <form action="{{ route('login.submit') }}" method="POST">
                    @csrf

                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email"placeholder="Enter your email" value="{{ old('email') }}" required>
                    </div>

                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="password" placeholder="Enter your password" required>
                    </div>

                    <div class="forgot">
                        <a href="{{ route('forgot.password') }}">Forgot password?</a>
                    </div>

                    <button type="submit" class="btn-login">
                        Sign in
                    </button>

                </form>

            </div>

            <div class="register">
                Don't have an account?
                <a href="{{ route('register') }}">
                    Create one
                </a>
            </div>

        </div>

    </div>

    </body>
</html>
