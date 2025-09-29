<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - {{ config('app.name') }}</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            margin: 0;
            padding: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .login-container {
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            text-align: center;
            max-width: 450px;
            width: 90%;
            backdrop-filter: blur(10px);
        }
        
        .logo {
            font-size: 3em;
            color: #667eea;
            margin-bottom: 15px;
            font-weight: bold;
        }
        
        .app-name {
            color: #333;
            margin-bottom: 10px;
            font-size: 1.8em;
            font-weight: 600;
        }
        
        .subtitle {
            color: #666;
            margin-bottom: 30px;
            font-size: 1.1em;
            line-height: 1.4;
        }
        
        .login-btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 16px 35px;
            font-size: 1.1em;
            border-radius: 30px;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: all 0.3s ease;
            min-width: 220px;
            font-weight: 600;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
        }
        
        .login-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.6);
            text-decoration: none;
            color: white;
        }
        
        .login-btn:active {
            transform: translateY(0);
        }
        
        .error-message {
            margin-bottom: 20px;
            padding: 15px;
            border-radius: 8px;
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
            text-align: left;
        }
        
        .success-message {
            margin-bottom: 20px;
            padding: 15px;
            border-radius: 8px;
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
            text-align: left;
        }
        
        .info-section {
            margin-top: 35px;
            padding: 25px;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border-radius: 10px;
            text-align: left;
        }
        
        .info-section h3 {
            margin-top: 0;
            color: #495057;
            font-size: 1.2em;
            margin-bottom: 15px;
        }
        
        .info-section ul {
            margin: 10px 0;
            padding-left: 20px;
        }
        
        .info-section li {
            margin: 8px 0;
            color: #6c757d;
            line-height: 1.4;
        }
        
        .security-note {
            margin-top: 20px;
            padding: 15px;
            background-color: #fff3cd;
            border: 1px solid #ffeaa7;
            border-radius: 8px;
            color: #856404;
            font-size: 0.9em;
            text-align: center;
        }
        
        .icon {
            width: 20px;
            height: 20px;
            fill: currentColor;
        }
        
        @media (max-width: 480px) {
            .login-container {
                padding: 30px 20px;
            }
            
            .logo {
                font-size: 2.5em;
            }
            
            .app-name {
                font-size: 1.5em;
            }
            
            .login-btn {
                padding: 14px 25px;
                font-size: 1em;
                min-width: 200px;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="logo">🔐</div>
        <h1 class="app-name">{{ config('app.name', 'Application') }}</h1>
        <p class="subtitle">Secure Single Sign-On Authentication<br>via WSO2 Identity Server</p>
        
        @if (session('success'))
            <div class="success-message">
                <strong>Success:</strong> {{ session('success') }}
            </div>
        @endif
        
        @if ($errors->has('oidc'))
            <div class="error-message">
                <strong>Authentication Error:</strong> {{ $errors->first('oidc') }}
            </div>
        @endif
        
        <a href="{{ $auth_url }}" class="login-btn">
            <svg class="icon" viewBox="0 0 24 24">
                <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
            </svg>
            Login with FIRS SSO
        </a>
        
        <div class="info-section">
            <h3>🚀 Application Features</h3>
            <ul>
                <li><strong>Single Sign-On:</strong> One login for all FIRS applications</li>
                <li><strong>Role-Based Access:</strong> Automatic dashboard routing based on your role</li>
                <li><strong>Secure Authentication:</strong> Industry-standard OIDC protocol</li>
                <li><strong>Session Management:</strong> Automatic token refresh and secure logout</li>
                <li><strong>User Profile:</strong> Access to your complete FIRS profile information</li>
            </ul>
        </div>
        
        <div class="security-note">
            <strong>🔒 Security Notice:</strong> Your credentials are never stored on this application. 
            Authentication is handled securely by FIRS Identity Server.
        </div>
    </div>
</body>
</html>