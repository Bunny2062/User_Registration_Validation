<?php
$name = $email = "";
$errors = [];
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];
    $confirmPassword = $_POST["confirm_password"];

    if (empty($name)) {
        $errors["name"] = "Name is required";
    }

    if (empty($email)) {
        $errors["email"] = "Email is required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors["email"] = "Invalid email format";
    }

    if (empty($password)) {
        $errors["password"] = "Password is required";
    } elseif (strlen($password) < 6) {
        $errors["password"] = "Password must be at least 6 characters";
    }

    if ($password !== $confirmPassword) {
        $errors["confirm_password"] = "Passwords do not match";
    }

    if (empty($errors)) {
        $file = "users.json";

        if (!file_exists($file)) {
            $errors["file"] = "User data file not found";
        } else {
            $jsonData = file_get_contents($file);
            $users = json_decode($jsonData, true) ?? [];

            $users[] = [
                "name" => $name,
                "email" => $email,
                "password" => password_hash($password, PASSWORD_DEFAULT)
            ];

            if (file_put_contents($file, json_encode($users, JSON_PRETTY_PRINT))) {
                $success = "Registration successful!";
                $name = $email = "";
            } else {
                $errors["file"] = "Failed to save user data";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>User Registration</title>
<style>
body {
    font-family: "Segoe UI", Tahoma, sans-serif;
    background: linear-gradient(135deg, #667eea, #764ba2);
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    margin: 0;
}
.container {
    background: #fff;
    width: 360px;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 15px 25px rgba(0,0,0,0.2);
}
h2 {
    text-align: center;
    margin-bottom: 20px;
}
label {
    font-weight: 600;
    font-size: 14px;
}
input {
    width: 100%;
    padding: 10px;
    margin: 6px 0 12px;
    border-radius: 5px;
    border: 1px solid #ccc;
}
button {
    width: 100%;
    background: #667eea;
    color: #fff;
    padding: 12px;
    border: none;
    border-radius: 6px;
    font-size: 15px;
    cursor: pointer;
}
button:hover {
    background: #5a67d8;
}
.error {
    color: red;
    font-size: 13px;
}
.success {
    background: #c6f6d5;
    color: #22543d;
    padding: 10px;
    border-radius: 5px;
    text-align: center;
    margin-bottom: 15px;
}
</style>
</head>
<body>

<div class="container">
<h2>User Registration</h2>

<?php if ($success): ?>
<div class="success"><?= $success ?></div>
<?php endif; ?>

<form method="post">
<label>Name</label>
<input type="text" name="name" value="<?= htmlspecialchars($name) ?>">
<span class="error"><?= $errors["name"] ?? "" ?></span>

<label>Email</label>
<input type="text" name="email" value="<?= htmlspecialchars($email) ?>">
<span class="error"><?= $errors["email"] ?? "" ?></span>

<label>Password</label>
<input type="password" name="password">
<span class="error"><?= $errors["password"] ?? "" ?></span>

<label>Confirm Password</label>
<input type="password" name="confirm_password">
<span class="error"><?= $errors["confirm_password"] ?? "" ?></span>

<button type="submit">Register</button>
</form>
</div>

</body>
</html>
