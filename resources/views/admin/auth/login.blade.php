<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Feane</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Poppins', sans-serif; }
        body { 
            background: linear-gradient(135deg, #1a1a2e 0%, #16162a 50%, #1a1a2e 100%); 
            min-height: 100vh; 
            display: flex; 
            align-items: center; 
            justify-content: center;
            padding: 20px;
        }
        .login-card { 
            background: linear-gradient(135deg, #222831 0%, #1a1a2e 100%);
            border-radius: 25px; 
            padding: 50px 40px; 
            width: 100%; 
            max-width: 420px; 
            box-shadow: 0 25px 60px rgba(0,0,0,0.5);
            border: 1px solid rgba(255,190,51,0.1);
        }
        .brand-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #ffbe33, #ff9500);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 35px;
            box-shadow: 0 15px 35px rgba(255,190,51,0.3);
        }
        .login-card h2 { 
            color: #fff; 
            font-weight: 700;
            margin-bottom: 8px;
        }
        .login-card .subtitle {
            color: #666;
            font-size: 14px;
            margin-bottom: 35px;
        }
        .form-label {
            color: #ffbe33;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 8px;
        }
        .form-control { 
            background: rgba(255,255,255,0.05);
            border: 2px solid rgba(255,255,255,0.1);
            border-radius: 12px;
            padding: 15px 20px;
            color: #fff;
            font-size: 15px;
        }
        .form-control::placeholder { color: #555; }
        .form-control:focus { 
            background: rgba(255,255,255,0.08);
            border-color: #ffbe33; 
            box-shadow: 0 0 25px rgba(255,190,51,0.15);
            color: #fff;
        }
        .btn-login { 
            background: linear-gradient(135deg, #ffbe33, #ff9500);
            border: none;
            border-radius: 12px;
            padding: 15px; 
            font-weight: 700;
            font-size: 16px;
            color: #222;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: all 0.3s;
        }
        .btn-login:hover { 
            transform: translateY(-3px);
            box-shadow: 0 15px 35px rgba(255,190,51,0.4);
            color: #222;
        }
        .back-link {
            color: #666;
            text-decoration: none;
            font-size: 14px;
            transition: all 0.3s;
        }
        .back-link:hover {
            color: #ffbe33;
        }
        .alert-danger {
            background: rgba(220,53,69,0.15);
            border: 1px solid rgba(220,53,69,0.3);
            color: #dc3545;
            border-radius: 12px;
            padding: 15px;
        }
        .input-icon {
            position: relative;
        }
        .input-icon i {
            position: absolute;
            left: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: #555;
        }
        .input-icon input {
            padding-left: 50px;
        }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="text-center">
            <div class="brand-icon">🍔</div>
            <h2>Admin Panel</h2>
            <p class="subtitle">Sign in to manage your restaurant</p>
        </div>

        @if($errors->any())
            <div class="alert alert-danger mb-4">
                <i class="fas fa-exclamation-circle me-2"></i>
                @foreach($errors->all() as $error)
                    {{ $error }}
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('admin.login.submit') }}">
            @csrf
            <div class="mb-4">
                <label class="form-label"><i class="fas fa-envelope me-2"></i>Email Address</label>
                <div class="input-icon">
                    <i class="fas fa-envelope"></i>
                    <input type="email" name="email" class="form-control" placeholder="admin@feane.com" value="{{ old('email') }}" required autofocus>
                </div>
            </div>
            <div class="mb-4">
                <label class="form-label"><i class="fas fa-lock me-2"></i>Password</label>
                <div class="input-icon">
                    <i class="fas fa-lock"></i>
                    <input type="password" name="password" class="form-control" placeholder="Enter your password" required>
                </div>
            </div>
            <button type="submit" class="btn btn-login w-100 mb-4">
                <i class="fas fa-sign-in-alt me-2"></i>Login
            </button>
        </form>

        <div class="text-center">
            <a href="{{ route('home') }}" class="back-link">
                <i class="fas fa-arrow-left me-2"></i>Back to Website
            </a>
        </div>
    </div>
</body>
</html>
