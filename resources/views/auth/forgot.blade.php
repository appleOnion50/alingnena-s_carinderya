<!DOCTYPE html>
<html lang="en">
    <head>
        <title>Forgot Password</title>

        <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Arial, sans-serif;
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
            border-radius:25px;
            display:block;
            object-fit: cover;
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
            font-size:42px; 
            font-weight:900;
            margin-bottom:20px;
        }

        .card{
            background:#efb48f;
            border-radius:30px;
            padding:25px 35px;
            box-shadow:15px 15px 20px rgba(0,0,0,.18);
        }

        .form-group{
            margin-bottom:15px;
        }

        label{
            display:block;
            color:#ff731d;
            font-size:16px; 
            font-weight:700;
            margin-bottom:8px;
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

        .bottom-link{
            text-align:center;
            margin-top:20px;
        }

        .bottom-link a{
            text-decoration:none;
            color:#5f7755;
            font-size:16px;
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
                font-size:32px;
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

            <h1 class="title">FORGOT PASSWORD</h1>

            <div class="card">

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

                <form action="{{ route('forgot.submit') }}" method="POST">
                    @csrf

                    <div class="form-group">
                        <label>Email Address</label>
                        <input type="email" name="email" placeholder="Enter your registered email" value="{{ old('email') }}" required>
                    </div>

                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="password" placeholder="Example: Kainan2026" required>
                        <small> Password must contain: 1 uppercase letter, 1 lowercase letter, 1 number, and be at least 6 characters long.</small>
                    </div>

                    <div class="form-group">
                        <label>Confirm New Password</label>
                        <input type="password" name="password_confirmation" placeholder="Confirm new password" required>
                    </div>

                    <button type="submit" class="btn">
                        Update Password
                    </button>

                </form>

            </div>

            <div class="bottom-link">
                <a href="{{ route('login') }}">Back to Login</a>
            </div>

        </div>

    </div>

    </body>
</html>