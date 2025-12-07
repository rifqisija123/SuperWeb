<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
<style>

body::-webkit-scrollbar {
    display: none;
}

/* Reset & body */
* { box-sizing: border-box; margin:0; padding:0; }
body {
    font-family: 'Inter', sans-serif;
    background: #d9d9d9;
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 10px;
}

/* Card */
.card {
    display: flex;
    width: 900px;
    max-width: 100%;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 8px 24px rgba(0,0,0,0.15);
    background: #f4f8f0;
    margin: auto;
}

/* Left panel */
.left {
    flex: 1;
    background: #c7e3c2;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 30px;
}

.pattern-box {
    width: 100%;
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 8px;
}

.shape {
    background: rgba(0,100,0,0.2);
    border-radius: 6px;
    aspect-ratio: 1/1;
}

/* Right panel */
.right {
    flex: 1;
    background: #eef5e7;
    padding: 40px 35px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
}

/* Text */
h2 {
    font-size: 26px;
    font-weight: 600;
    color: #4a6b45;
    margin-bottom: 8px;
    text-align: center;
}

p {
    font-size: 14px;
    color: #789c74;
    margin-bottom: 20px;
    text-align: center;
}

/* Form */
form {
    width: 100%;
    max-width: 320px;
    display: flex;
    flex-direction: column;
    gap: 14px;
}

.input-group {
    position: relative;
    width: 100%;
}

.input-group input {
    width: 100%;
    padding: 12px 40px 12px 14px;
    font-size: 14px;
    border-radius: 8px;
    border: 1px solid #bcd3b6;
    background: #dcead7;
    outline: none;
    transition: all 0.2s;
}

.input-group input:focus {
    border-color: #8fbf7c;
    box-shadow: 0 0 5px rgba(143,191,124,0.3);
}

/* Toggle password */
.toggle-password {
    position: absolute;
    top: 50%;
    right: 12px;
    transform: translateY(-50%);
    cursor: pointer;
    width: 22px;
    height: 22px;
    display: flex;
    align-items: center;
    justify-content: center;
    user-select: none;
}

.toggle-password svg {
    width: 20px;
    height: 20px;
    fill: #a0a0a0;
    transition: fill 0.2s;
}

.toggle-password.active svg {
    fill: #4a6b45;
}

/* Button */
button {
    padding: 12px;
    font-size: 15px;
    font-weight: 600;
    color: #fff;
    background: #8fbf7c;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.2s;
}

button:hover {
    background: #7aad69;
    transform: translateY(-1px);
}

/* Links */
.links {
    margin-top: 15px;
    font-size: 13px;
    text-align: center;
    color: #789c74;
}

.links a {
    color: #4a6b45;
    font-weight: 500;
    text-decoration: none;
}

/* Error */
.alert-error {
    width: 100%;
    background: #fee2e2;
    color: #b91c1c;
    padding: 10px 12px;
    border-radius: 6px;
    font-size: 14px;
    margin-bottom: 10px;
}

/* Responsive mobile */
@media (max-width: 768px) {
    body {
        padding: 0;
    }
    .card {
        flex-direction: column;
        width: 100%;
        max-width: 400px;
        margin: auto;
    }
    .left { display: none; }
    .right {
        width: 100%;
        padding: 30px 20px;
        align-items: center;
    }
    h2 { font-size: 22px; }
    p { font-size: 13px; }
    form { max-width: 100%; }
    .input-group input { font-size: 14px; padding: 10px 36px 10px 12px; }
    button { font-size: 14px; padding: 10px; }
    .links { font-size: 12px; }
}
</style>
</head>
<body>

<div class="card">
    <div class="left">
        <div class="pattern-box">
            @for($i = 0; $i < 16; $i++)
                <div class="shape"></div>
            @endfor
        </div>
    </div>
    <div class="right">
        <h2>Welcome to the Super Website</h2>
        <p>To get started, please login.</p>

        @if ($errors->any())
            <div class="alert-error">
                <ul style="margin:0; padding-left:18px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="/login">
            @csrf
            <div class="input-group">
                <input type="email" name="email" placeholder="Email Address" value="{{ old('email') }}">
            </div>

            <div class="input-group">
                <input type="password" id="password" name="password" placeholder="Password">
                <span class="toggle-password" onclick="togglePassword('password', this)">
                    <svg viewBox="0 0 24 24">
                        <path class="eye-hidden" d="M12 4.5C7.305 4.5 3.106 7.36 1.5 12c1.606 4.64 5.805 7.5 10.5 7.5s8.894-2.86 10.5-7.5C20.894 7.36 16.695 4.5 12 4.5zm0 12a4.5 4.5 0 1 1 0-9 4.5 4.5 0 0 1 0 9zm0-7.5a3 3 0 1 0 0 6 3 3 0 0 0 0-6z"/>
                    </svg>
                </span>
            </div>

            <button type="submit">LOGIN</button>
        </form>

        <div class="links">
            Forgot your password? <a href="#">Click here</a><br>
            Don’t have an account? <a href="{{ route('register') }}">Register now</a>
        </div>
    </div>
</div>

<script>
function togglePassword(id, el) {
    const input = document.getElementById(id);
    const svg = el.querySelector('svg');
    if(input.type === 'password') {
        input.type = 'text';
        el.classList.add('active');
        svg.innerHTML = '<path d="M12 4.5C7.305 4.5 3.106 7.36 1.5 12c1.606 4.64 5.805 7.5 10.5 7.5s8.894-2.86 10.5-7.5C20.894 7.36 16.695 4.5 12 4.5zm0 12a4.5 4.5 0 1 1 0-9 4.5 4.5 0 0 1 0 9z"/>';
    } else {
        input.type = 'password';
        el.classList.remove('active');
        svg.innerHTML = '<path d="M12 4.5C7.305 4.5 3.106 7.36 1.5 12c1.606 4.64 5.805 7.5 10.5 7.5s8.894-2.86 10.5-7.5C20.894 7.36 16.695 4.5 12 4.5zm0 12a4.5 4.5 0 1 1 0-9 4.5 4.5 0 0 1 0 9zm0-7.5a3 3 0 1 0 0 6 3 3 0 0 0 0-6z"/>';
    }
}
</script>

</body>
</html>
