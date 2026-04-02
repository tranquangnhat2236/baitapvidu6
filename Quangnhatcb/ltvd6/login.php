<?php
$errors = [];
$email = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = htmlspecialchars(trim($_POST["email"] ?? ""));
    $password = $_POST["password"] ?? "";

    if ($email == "") {
        $errors["email"] = "Vui lòng nhập email.";
    }

    if ($password == "") {
        $errors["password"] = "Vui lòng nhập mật khẩu.";
    }

    if (empty($errors)) {
        if (isset($_COOKIE["email"]) && isset($_COOKIE["password"])) {
            if ($email === $_COOKIE["email"] && $password === $_COOKIE["password"]) {
                header("Location: success.php");
                exit();
            } else {
                $errors["login"] = "Email hoặc mật khẩu không chính xác.";
            }
        } else {
            $errors["login"] = "Không tìm thấy thông tin tài khoản. Vui lòng đăng ký.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="./reset.css">
<link rel="stylesheet" href="./style.css">
<title>Login Page</title>
</head>

<body>

<div class="wrapper fade-in-down">
<div id="form-content">

<!-- Tabs -->
<a href="/LTW_ltvd5-main/login.php">
<h2 class="active">Đăng nhập</h2>
</a>

<a href="/LTW_ltvd5-main/register.php">
<h2 class="inactive underline-hover">Đăng ký</h2>
</a>

<!-- Icon -->
<div class="fade-in first">
<img src="./imgs/avatar.png" id="avatar" alt="User Icon">
</div>

<!-- Login Form -->
<form method="POST" action="">
<?php if (isset($errors['login'])) echo "<p style='color:red; font-size:14px; margin-bottom: 10px;'>".$errors['login']."</p>"; ?>
<?php if (isset($errors['email'])) echo "<p style='color:red; font-size:14px; margin-bottom: 5px; text-align: left; margin-left: 35px;'>".$errors['email']."</p>"; ?>
<input
type="email"
class="fade-in second"
name="email"
placeholder="Email"
value="<?php echo htmlspecialchars($email); ?>"
>

<?php if (isset($errors['password'])) echo "<p style='color:red; font-size:14px; margin-bottom: 5px; text-align: left; margin-left: 35px;'>".$errors['password']."</p>"; ?>
<input
type="password"
class="fade-in third"
name="password"
placeholder="Mật khẩu"
>

<input
type="submit"
class="fade-in fourth"
value="Đăng nhập"
>

</form>

<!-- Footer -->
<div id="form-footer">
<a class="underline-hover" href="#">Quên mật khẩu?</a>
</div>

</div>
</div>

</body>
</html>