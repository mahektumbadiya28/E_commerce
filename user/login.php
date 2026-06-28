<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login </title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/css/login.css">
</head>

<body>

    <div class="login-box">
        <h2>Welcome Back 👋</h2>

        <!-- Show error from URL -->
        <?php if (isset($_GET['error'])): ?>
            <p style="color: red; text-align: center;"><?= $_GET['error']; ?></p>
        <?php endif; ?>

        <form action="log.php" method="post" onsubmit="return display()">
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" name="email" id="email" placeholder="Enter your email">
            </div>
            <div class="form-group" style="position: relative;">
                <label for="pass">Password</label>
                <input type="password" name="password" id="pass" placeholder="Enter your password" />
                <!-- Eye Icon -->
                <span onclick="togglePassword()" style="position: absolute; right: 15px; top: 38px; cursor: pointer;">👁️</span>
            </div>


            <button type="submit" class="submit-btn">Login</button>
        </form>

        <div class="link-box">
            <p style="margin-bottom: 5px; ">Don't have an account?</p>
            <a href="register.php" class="submit-btn" style="display: inline-block; margin-bottom: 10px; text-align: center;">Sign Up</a>
            <a href="forgot.html" style=" text-align: center;">Forgot your password?</a>
        </div>
    </div>

    <script>
        function togglePassword() {
        const passInput = document.getElementById("pass");
        if (passInput.type === "password") {
            passInput.type = "text"; // Show
            toggleIcon.textContent = "🙈";

        } else {
            passInput.type = "password"; // Hide
        }
    }

    </script>

    <script>
        function display() {
            let email = document.getElementById('email');
            let pass = document.getElementById('pass');

            if (email.value.trim() === "") {
                alert("Please enter your email");
                email.focus();
                return false;
            }

            if (pass.value.trim() === "") {
                alert("Please enter your password");
                pass.focus();
                return false;
            }

            return true;
        }

        document.addEventListener("DOMContentLoaded", function () {
            let inputs = document.querySelectorAll("input");
            inputs.forEach(input => {
                input.addEventListener("input", function () {
                    input.style.backgroundColor = input.value.trim() !== "" ? "#e0ffe0" : "white";
                });
            });
        });

    </script>
</body>
</html>
