<?php
session_start();
include("config.php");

$success = "";
$error   = "";

if(isset($_POST['register'])){

    $username = $_POST['username'];
    $email    = $_POST['email'];
    $password = $_POST['password'];

    // Check if username already taken
    $check = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
    if(mysqli_num_rows($check) > 0){
        $error = "Username already taken. Try another.";
    } else {
        $sql = "INSERT INTO users (username, email, password)
                VALUES ('$username', '$email', '$password')";

        if(mysqli_query($conn, $sql)){
            $success = "Account created successfully!";
        } else {
            $error = "Error: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register — ChatSpace</title>

    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">

    <style>
        *, *::before, *::after {
            margin: 0; padding: 0;
            box-sizing: border-box;
        }

        :root {
            --accent:  #7c6af7;
            --accent2: #f76a8c;
            --dark:    #0d0d14;
            --card:    #13131f;
            --border:  rgba(255,255,255,0.07);
            --text:    #e8e8f0;
            --muted:   #6b6b80;
        }

        body {
            min-height: 100vh;
            background: var(--dark);
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'DM Sans', sans-serif;
            overflow: hidden;
            position: relative;
        }

        body::before, body::after {
            content: "";
            position: fixed;
            border-radius: 50%;
            filter: blur(90px);
            opacity: 0.22;
            pointer-events: none;
            animation: drift 10s ease-in-out infinite alternate;
        }
        body::before {
            width: 500px; height: 500px;
            background: var(--accent);
            top: -150px; left: -150px;
        }
        body::after {
            width: 400px; height: 400px;
            background: var(--accent2);
            bottom: -120px; right: -100px;
            animation-delay: -5s;
        }

        @keyframes drift {
            from { transform: translate(0,0) scale(1);          }
            to   { transform: translate(40px,30px) scale(1.08); }
        }

        .grid-bg {
            position: fixed; inset: 0;
            background-image:
                linear-gradient(rgba(255,255,255,0.025) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,0.025) 1px, transparent 1px);
            background-size: 40px 40px;
            pointer-events: none;
        }

        .card {
            position: relative;
            z-index: 10;
            width: 100%;
            max-width: 440px;
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 24px;
            padding: 48px 44px 44px;
            box-shadow: 0 0 0 1px rgba(124,106,247,0.1), 0 30px 80px rgba(0,0,0,0.6);
            animation: slideUp 0.6s cubic-bezier(0.16,1,0.3,1) both;
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(30px); }
            to   { opacity: 1; transform: translateY(0);    }
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 32px;
        }

        .brand-icon {
            width: 40px; height: 40px;
            background: linear-gradient(135deg, var(--accent), var(--accent2));
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 18px;
        }

        .brand-name {
            font-family: 'Syne', sans-serif;
            font-weight: 800;
            font-size: 20px;
            color: var(--text);
            letter-spacing: -0.5px;
        }

        h2 {
            font-family: 'Syne', sans-serif;
            font-size: 26px;
            font-weight: 700;
            color: var(--text);
            letter-spacing: -0.8px;
            margin-bottom: 6px;
        }

        .subtitle {
            font-size: 14px;
            color: var(--muted);
            margin-bottom: 28px;
        }

        .alert {
            border-radius: 10px;
            padding: 12px 16px;
            font-size: 13px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .alert-error {
            background: rgba(247,106,140,0.1);
            border: 1px solid rgba(247,106,140,0.3);
            color: #f76a8c;
            animation: shake 0.4s ease;
        }

        @keyframes shake {
            0%,100% { transform: translateX(0);    }
            20%,60%  { transform: translateX(-6px); }
            40%,80%  { transform: translateX(6px);  }
        }

        .field { margin-bottom: 16px; }

        label {
            display: block;
            font-size: 12px;
            font-weight: 500;
            letter-spacing: 0.8px;
            text-transform: uppercase;
            color: var(--muted);
            margin-bottom: 8px;
        }

        .input-wrap { position: relative; }

        .input-wrap svg {
            position: absolute;
            left: 14px; top: 50%;
            transform: translateY(-50%);
            opacity: 0.35;
            pointer-events: none;
        }

        input[type="text"],
        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 13px 14px 13px 42px;
            background: rgba(255,255,255,0.04);
            border: 1px solid var(--border);
            border-radius: 10px;
            color: var(--text);
            font-family: 'DM Sans', sans-serif;
            font-size: 15px;
            outline: none;
            transition: border-color 0.2s, background 0.2s;
        }

        input:focus {
            border-color: var(--accent);
            background: rgba(124,106,247,0.06);
        }

        input::placeholder { color: var(--muted); }

        .strength-bar {
            display: flex;
            gap: 4px;
            margin-top: 8px;
        }

        .strength-bar span {
            flex: 1;
            height: 3px;
            border-radius: 99px;
            background: var(--border);
            transition: background 0.3s;
        }

        .strength-label {
            font-size: 11px;
            color: var(--muted);
            margin-top: 5px;
        }

        .btn {
            width: 100%;
            padding: 14px;
            margin-top: 8px;
            border: none;
            border-radius: 10px;
            background: linear-gradient(135deg, var(--accent), #9b7ff7);
            color: #fff;
            font-family: 'Syne', sans-serif;
            font-size: 15px;
            font-weight: 700;
            letter-spacing: 0.3px;
            cursor: pointer;
            transition: opacity 0.2s, transform 0.15s;
        }

        .btn:hover { opacity: 0.92; transform: translateY(-1px); }
        .btn:active { transform: translateY(0); }

        .divider {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 22px 0;
            color: var(--muted);
            font-size: 12px;
        }
        .divider::before, .divider::after {
            content: ""; flex: 1;
            height: 1px; background: var(--border);
        }

        .login-link {
            text-align: center;
            font-size: 14px;
            color: var(--muted);
        }

        .login-link a {
            color: var(--accent);
            text-decoration: none;
            font-weight: 500;
            transition: color 0.2s;
        }

        .login-link a:hover { color: #9b7ff7; text-decoration: underline; }

        .success-screen {
            text-align: center;
            padding: 20px 0;
        }

        .success-icon {
            width: 64px; height: 64px;
            background: rgba(110,247,155,0.1);
            border: 1px solid rgba(110,247,155,0.25);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 28px;
            margin: 0 auto 20px;
            animation: popIn 0.4s cubic-bezier(0.16,1,0.3,1) both;
        }

        @keyframes popIn {
            from { transform: scale(0.5); opacity: 0; }
            to   { transform: scale(1);   opacity: 1; }
        }

        .success-screen h3 {
            font-family: 'Syne', sans-serif;
            font-size: 20px;
            font-weight: 700;
            color: var(--text);
            margin-bottom: 8px;
        }

        .success-screen p {
            color: var(--muted);
            font-size: 14px;
            margin-bottom: 24px;
        }
    </style>
</head>

<body>
<div class="grid-bg"></div>

<div class="card">

    <div class="brand">
        <div class="brand-icon">💬</div>
        <div class="brand-name">ChatSpace</div>
    </div>

    <?php if($success): ?>

        <div class="success-screen">
            <div class="success-icon">✓</div>
            <h3>You're all set!</h3>
            <p>Your account has been created successfully.</p>
            <a href="login.php" class="btn" style="display:block; text-decoration:none; text-align:center;">
                Go to Login →
            </a>
        </div>

    <?php else: ?>

        <h2>Create account</h2>
        <p class="subtitle">Join ChatSpace and start chatting today</p>

        <?php if($error): ?>
            <div class="alert alert-error">
                <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="12" r="10"/>
                    <line x1="12" y1="8" x2="12" y2="12"/>
                    <line x1="12" y1="16" x2="12.01" y2="16"/>
                </svg>
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <form method="POST" autocomplete="off">

            <div class="field">
                <label>Username</label>
                <div class="input-wrap">
                    <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="white" stroke-width="2">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                        <circle cx="12" cy="7" r="4"/>
                    </svg>
                    <input type="text" name="username" placeholder="Choose a username" required
                           value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>">
                </div>
            </div>

            <div class="field">
                <label>Email</label>
                <div class="input-wrap">
                    <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="white" stroke-width="2">
                        <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                        <polyline points="22,6 12,13 2,6"/>
                    </svg>
                    <input type="email" name="email" placeholder="Enter your email" required
                           value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                </div>
            </div>

            <div class="field">
                <label>Password</label>
                <div class="input-wrap">
                    <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="white" stroke-width="2">
                        <rect x="3" y="11" width="18" height="11" rx="2"/>
                        <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                    </svg>
                    <input type="password" name="password" id="password"
                           placeholder="Create a password" required
                           oninput="checkStrength(this.value)">
                </div>
                <div class="strength-bar">
                    <span id="s1"></span>
                    <span id="s2"></span>
                    <span id="s3"></span>
                    <span id="s4"></span>
                </div>
                <div class="strength-label" id="strength-label">Enter a password</div>
            </div>

            <button type="submit" name="register" class="btn">Create Account →</button>

        </form>

        <div class="divider">or</div>

        <div class="login-link">
            Already have an account? <a href="login.php">Sign in</a>
        </div>

    <?php endif; ?>

</div>

<script>
function checkStrength(val) {
    const bars  = [document.getElementById('s1'), document.getElementById('s2'),
                   document.getElementById('s3'), document.getElementById('s4')];
    const lbl   = document.getElementById('strength-label');
    let score   = 0;

    if(val.length >= 6)                         score++;
    if(val.length >= 10)                        score++;
    if(/[A-Z]/.test(val) && /[0-9]/.test(val)) score++;
    if(/[^A-Za-z0-9]/.test(val))               score++;

    const colors = ['#f76a8c','#f7a76a','#f7e06a','#6ef79b'];
    const labels = ['Weak','Fair','Good','Strong'];

    bars.forEach((b, i) => {
        b.style.background = i < score ? colors[score - 1] : 'rgba(255,255,255,0.07)';
    });

    lbl.textContent  = score > 0 ? labels[score - 1] : 'Enter a password';
    lbl.style.color  = score > 0 ? colors[score - 1] : '#6b6b80';
}
</script>

</body>
</html>