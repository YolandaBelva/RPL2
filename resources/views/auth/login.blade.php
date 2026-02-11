<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Login - Facility Reporting Portal</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background: #e5e7eb;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .login-container {
            width: 100%;
            max-width: 400px;
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.07);
            padding: 40px 32px;
        }

        .avatar-container {
            display: flex;
            justify-content: center;
            margin-bottom: 24px;
        }

        .avatar-icon {
            width: 72px;
            height: 72px;
            background: #f3f4f6;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .avatar-icon svg {
            width: 36px;
            height: 36px;
        }

        h2 {
            text-align: center;
            font-size: 24px;
            font-weight: 600;
            color: #111827;
            margin: 0 0 8px 0;
        }

        .subtitle {
            text-align: center;
            font-size: 14px;
            color: #6b7280;
            margin: 0 0 32px 0;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-size: 14px;
            font-weight: 500;
            color: #374151;
            margin-bottom: 8px;
        }

        .input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-icon {
            position: absolute;
            left: 14px;
            display: flex;
            align-items: center;
            pointer-events: none;
            color: #9ca3af;
        }

        .input-icon svg {
            width: 18px;
            height: 18px;
        }

        .eye-icon {
            position: absolute;
            right: 14px;
            display: flex;
            align-items: center;
            cursor: pointer;
            color: #9ca3af;
        }

        .eye-icon svg {
            width: 18px;
            height: 18px;
        }

        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 12px 14px 12px 44px;
            border-radius: 8px;
            border: 1px solid #d1d5db;
            font-size: 14px;
            color: #111827;
            background: #fff;
            transition: all 0.2s;
        }

        input[type="password"] {
            padding-right: 44px;
        }

        input::placeholder {
            color: #9ca3af;
        }

        input:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        .forgot-password {
            text-align: right;
            margin-top: -8px;
            margin-bottom: 24px;
        }

        .forgot-password a {
            font-size: 13px;
            color: #3b82f6;
            text-decoration: none;
            font-weight: 500;
        }

        .forgot-password a:hover {
            text-decoration: underline;
        }

        .btn-login {
            width: 100%;
            padding: 13px;
            border: none;
            border-radius: 8px;
            background: #2563eb;
            color: white;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s;
            margin-bottom: 24px;
        }

        .btn-login:hover {
            background: #1d4ed8;
        }

        .btn-login:active {
            background: #1e40af;
        }

        .footer-links {
            text-align: center;
        }

        .footer-links p {
            font-size: 14px;
            color: #6b7280;
            margin: 12px 0;
        }

        .footer-links a {
            color: #3b82f6;
            text-decoration: none;
            font-weight: 500;
        }

        .footer-links a:hover {
            text-decoration: underline;
        }

        #error {
            color: #dc2626;
            font-size: 13px;
            margin-top: 8px;
            text-align: center;
            display: none;
        }

        #error.show {
            display: block;
        }

        /* Responsive */
        @media (max-width: 480px) {
            .login-container {
                padding: 32px 24px;
            }
        }
    </style>
</head>
<body>

<div class="login-container">
    <h2>Student Login</h2>
    <p class="subtitle">Access the Facility Reporting Portal</p>

    <form onsubmit="event.preventDefault(); login();">
        <div class="form-group">
            <label for="username">NIM (Student ID)</label>
            <div class="input-wrapper">
                <span class="input-icon">
                    <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12 2C6.48 2 2 6.48 2 12C2 17.52 6.48 22 12 22C17.52 22 22 17.52 22 12C22 6.48 17.52 2 12 2ZM12 5C13.66 5 15 6.34 15 8C15 9.66 13.66 11 12 11C10.34 11 9 9.66 9 8C9 6.34 10.34 5 12 5ZM12 19.2C9.5 19.2 7.29 17.92 6 15.98C6.03 13.99 10 12.9 12 12.9C13.99 12.9 17.97 13.99 18 15.98C16.71 17.92 14.5 19.2 12 19.2Z" fill="currentColor"/>
                    </svg>
                </span>
                <input type="text" id="username" placeholder="e.g. 12345678" required>
            </div>
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <div class="input-wrapper">
                <span class="input-icon">
                    <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M18 8H17V6C17 3.24 14.76 1 12 1C9.24 1 7 3.24 7 6V8H6C4.9 8 4 8.9 4 10V20C4 21.1 4.9 22 6 22H18C19.1 22 20 21.1 20 20V10C20 8.9 19.1 8 18 8ZM12 17C10.9 17 10 16.1 10 15C10 13.9 10.9 13 12 13C13.1 13 14 13.9 14 15C14 16.1 13.1 17 12 17ZM15.1 8H8.9V6C8.9 4.29 10.29 2.9 12 2.9C13.71 2.9 15.1 4.29 15.1 6V8Z" fill="currentColor"/>
                    </svg>
                </span>
                <input type="password" id="password" placeholder="••••••••" required>
                <span class="eye-icon" onclick="togglePassword()">
                    <svg id="eye-icon-svg" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12 4.5C7 4.5 2.73 7.61 1 12C2.73 16.39 7 19.5 12 19.5C17 19.5 21.27 16.39 23 12C21.27 7.61 17 4.5 12 4.5ZM12 17C9.24 17 7 14.76 7 12C7 9.24 9.24 7 12 7C14.76 7 17 9.24 17 12C17 14.76 14.76 17 12 17ZM12 9C10.34 9 9 10.34 9 12C9 13.66 10.34 15 12 15C13.66 15 15 13.66 15 12C15 10.34 13.66 9 12 9Z" fill="currentColor"/>
                    </svg>
                </span>
            </div>
        </div>

        <div class="forgot-password">
            <a href="#">Forgot Password?</a>
        </div>

        <button type="submit" class="btn-login">Log In</button>

        <p id="error"></p>
    </form>

    <div class="footer-links">
        <p>Are you staff? <a href="#">Staff Login</a></p>
    </div>
</div>

<script src="{{ asset('js/AuthService.js') }}"></script>

<script>
function togglePassword() {
    const passwordInput = document.getElementById('password');
    const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
    passwordInput.setAttribute('type', type);
}

async function login() {
    const username = document.getElementById("username").value;
    const password = document.getElementById("password").value;
    const errorElement = document.getElementById("error");

    // Clear previous error
    errorElement.innerText = "";
    errorElement.classList.remove("show");

    try {
        const data = await authService.login(username, password);

        if (data.token) {
            authService.saveToken(data.token);
            window.location.href = "/dashboard";
        } else {
            errorElement.innerText = data.message || "Login failed. Please check your credentials.";
            errorElement.classList.add("show");
        }

    } catch (error) {
        errorElement.innerText = "Login failed. Please check your credentials and try again.";
        errorElement.classList.add("show");
    }
}
</script>
</body>
</html>