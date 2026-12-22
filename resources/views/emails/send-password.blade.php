<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Account Password</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .container {
            background-color: #f9f9f9;
            border-radius: 10px;
            padding: 30px;
            border: 1px solid #e0e0e0;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        .header h1 {
            color: #0d6efd;
            margin: 0;
        }
        .content {
            background-color: #ffffff;
            padding: 25px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .password-box {
            background-color: #f8f9fa;
            border: 2px solid #0d6efd;
            border-radius: 5px;
            padding: 15px;
            text-align: center;
            margin: 20px 0;
        }
        .password-box .password {
            font-size: 24px;
            font-weight: bold;
            color: #0d6efd;
            letter-spacing: 2px;
            font-family: 'Courier New', monospace;
        }
        .info-box {
            background-color: #fff3cd;
            border-left: 4px solid #ffc107;
            padding: 15px;
            margin: 20px 0;
            border-radius: 4px;
        }
        .footer {
            text-align: center;
            color: #666;
            font-size: 12px;
            margin-top: 30px;
        }
        .button {
            display: inline-block;
            padding: 12px 30px;
            background-color: #0d6efd;
            color: #ffffff;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Welcome to Smart Bankers!</h1>
        </div>
        
        <div class="content">
            <p>Hello <strong>{{ $user->name }}</strong>,</p>
            
            <p>Thank you for registering with us! Your account has been successfully created.</p>
            
            <p>Your login credentials are:</p>
            
            <div class="password-box">
                <div style="margin-bottom: 10px; color: #666;">Your Password:</div>
                <div class="password">{{ $password }}</div>
            </div>
            
            <p>You can login using:</p>
            <ul>
                <li><strong>Phone:</strong> {{ $user->phone }}</li>
                @if($user->email)
                <li><strong>Email:</strong> {{ $user->email }}</li>
                @endif
            </ul>
            
            <div class="info-box">
                <strong>⚠️ Important:</strong> Please keep this password safe and do not share it with anyone. 
                You can change your password after logging in.
            </div>
            
            <div style="text-align: center;">
                <a href="{{ route('login') }}" class="button">Login Now</a>
            </div>
        </div>
        
        <div class="footer">
            <p>This is an automated message. Please do not reply to this email.</p>
            <p>&copy; {{ date('Y') }} Smart Bankers. All rights reserved.</p>
        </div>
    </div>
</body>
</html>

