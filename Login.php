<?php
// Redirect sedini mungkin agar tidak kena "headers already sent"
if (isset($_POST['submit_login'])) {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    if ($username === 'admin' && $password === '12345678') {
        header('Location: form_text.php');
        exit();
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Login</title>
    <style>
        :root {
            --bg1: #0ea5e9;
            --bg2: #6366f1;
            --card: rgba(255, 255, 255, 0.92);
            --text: #0f172a;
            --muted: #475569;
            --border: rgba(15, 23, 42, 0.12);
            --primary: #4f46e5;
            --primaryHover: #4338ca;
            --dangerBg: rgba(239, 68, 68, 0.12);
            --dangerBorder: rgba(239, 68, 68, 0.35);
            --dangerText: #b91c1c;
        }

        * { box-sizing: border-box; }

        body {
            font-family: Arial, sans-serif;
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            color: var(--text);
            background: radial-gradient(1200px 600px at 20% 0%, rgba(255,255,255,0.25), transparent 60%),
                        linear-gradient(135deg, var(--bg1), var(--bg2));
        }

        .login-box {
            width: 100%;
            max-width: 420px;
            padding: 22px;
            border-radius: 16px;
            background: var(--card);
            border: 1px solid var(--border);
            box-shadow: 0 18px 40px rgba(2, 6, 23, 0.22);
            backdrop-filter: blur(10px);
        }

        .header {
            display: flex;
            flex-direction: column;
            gap: 6px;
            margin-bottom: 18px;
        }

        .login-box h2 {
            margin: 0;
            font-size: 24px;
            letter-spacing: 0.2px;
        }

        .login-box .sub {
            margin: 0;
            color: var(--muted);
            font-size: 14px;
        }

        .input-group { margin-bottom: 14px; }

        .input-group label {
            display: block;
            margin-bottom: 6px;
            font-size: 14px;
            color: var(--muted);
        }

        .input-group input {
            width: 100%;
            padding: 11px 12px;
            border-radius: 12px;
            border: 1px solid var(--border);
            outline: none;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
            background: rgba(255,255,255,0.9);
            font-size: 14px;
        }

        .input-group input:focus {
            border-color: rgba(79, 70, 229, 0.55);
            box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.18);
        }

        .submit-btn {
            width: 100%;
            padding: 12px 14px;
            background-color: var(--primary);
            color: white;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            font-weight: 700;
            font-size: 14px;
            transition: transform 0.05s ease, background-color 0.15s ease, box-shadow 0.15s ease;
            box-shadow: 0 10px 22px rgba(79, 70, 229, 0.24);
        }

        .submit-btn:hover { background-color: var(--primaryHover); }
        .submit-btn:active { transform: translateY(1px); }

        .pesan-gagal {
            margin-top: 16px;
            padding: 12px 12px;
            border-radius: 12px;
            color: var(--dangerText);
            border: 1px solid var(--dangerBorder);
            background: var(--dangerBg);
            font-size: 14px;
            font-weight: 600;
        }
    </style>
</head>
<body>

<div class="login-box">
    <div class="header">
        <h2>Login</h2>
        <p class="sub">Masuk untuk melanjutkan ke form input.</p>
    </div>

    <form action="" method="post">
        <div class="input-group">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" required>
        </div>

        <div class="input-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
        </div>

        <button type="submit" name="submit_login" class="submit-btn">Login</button>
    </form>

    <?php
    if (isset($_POST['submit_login'])) {
        $username = $_POST['username'];
        $password = $_POST['password'];

        if ($username === 'admin' && $password === '12345678') {
            // redirect ditangani di bagian atas file agar tidak kena headers already sent
            // (bagian ini hanya untuk jaga-jaga jika ada kondisi berbeda)
            header('Location: form_text.php');
            exit();
        } else {
            echo '<div class="pesan-gagal">Login gagal! Periksa username dan password Anda.</div>';
        }
    }
    ?>
</div>

</body>
</html>
