<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - JobAlert Portal</title>

    <!-- 🔒 CSS SAME AS YOU PROVIDED (NO CHANGE) -->
    <style>
        *{margin:0;padding:0;box-sizing:border-box}
        body{
            font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif;
            background:linear-gradient(135deg,#f5f7fa 0%,#e4edf9 100%);
            min-height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            padding:20px;
            color:#333
        }
        .login-container{
            width:100%;
            max-width:420px;
            background:#fff;
            border-radius:12px;
            box-shadow:0 10px 30px rgba(0,40,100,.1);
            padding:32px
        }
        .login-header{text-align:center;margin-bottom:28px}
        .login-header h1{font-size:28px;font-weight:700;color:#1a365d}
        .login-header p{color:#64748b}
        .form-group{margin-bottom:24px}
        label{font-weight:600;font-size:14px;margin-bottom:8px;display:block}
        .form-control{
            width:100%;
            padding:14px 16px;
            border:1px solid #cbd5e0;
            border-radius:8px;
            font-size:16px
        }
        .input-with-toggle{position:relative}
        .toggle-password{
            position:absolute;
            right:12px;
            top:50%;
            transform:translateY(-50%);
            background:none;
            border:none;
            cursor:pointer;
            color:#3182ce
        }
        .btn{
            width:100%;
            padding:14px;
            background:linear-gradient(to right,#2b6cb0,#1a365d);
            color:#fff;
            border:none;
            border-radius:8px;
            font-size:16px;
            font-weight:600;
            cursor:pointer
        }
        .form-footer{
            display:flex;
            justify-content:space-between;
            margin-top:20px
        }
        .form-link{
            font-size:14px;
            color:#3182ce;
            text-decoration:none
        }
        .alert{
            padding:12px;
            border-radius:8px;
            margin-bottom:20px;
            font-size:14px;
            text-align:center
        }
        .alert-error{
            background:#fee2e2;
            color:#b91c1c;
            border:1px solid #fecaca
        }
    </style>
</head>

<body>

<div class="login-container">

    <!-- 🔹 HEADER -->
    <div class="login-header">
        <h1>JobAlert Portal</h1>
        <p>Sign in to your account</p>
    </div>

    <!-- 🔴 PHP ERROR MESSAGE -->
    <?php
    if (isset($_GET['error'])) {
        echo "<div class='alert alert-error'>".$_GET['error']."</div>";
    }
    ?>

    <!-- 🔐 LOGIN FORM -->
    <form method="post" action="login-process.php">

        <div class="form-group">
            <label>Username</label>
            <input 
                type="text" 
                name="username" 
                class="form-control" 
                placeholder="Enter your username"
                required
            >
        </div>

        <div class="form-group">
            <label>Password</label>
            <div class="input-with-toggle">
                <input 
                    type="password" 
                    name="password" 
                    id="password"
                    class="form-control" 
                    placeholder="Enter your password"
                    required
                >
                <button type="button" id="togglePassword" class="toggle-password">
                    Show
                </button>
            </div>
        </div>

        <button type="submit" name="login" class="btn">Sign In</button>

        <!-- 🔗 FOOTER -->
        <div class="form-footer">
            <a href="forgot-password.php" class="form-link">Forgot Password?</a>
        </div>

    </form>
</div>


<!-- ✅ PASSWORD TOGGLE JS -->
<script>
    const toggleBtn = document.getElementById("togglePassword");
    const password = document.getElementById("password");

    toggleBtn.addEventListener("click", () => {
        if (password.type === "password") {
            password.type = "text";
            toggleBtn.innerText = "Hide";
        } else {
            password.type = "password";
            toggleBtn.innerText = "Show";
        }
    });
</script>

</body>
</html>
