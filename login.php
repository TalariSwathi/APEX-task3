<?php
session_start();
include 'db.php';

$message = "";
$messageColor = "red";

if(isset($_POST['login']))
{
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Server-side Validation
    if(empty($email) || empty($password))
    {
        $message = "Please fill in all fields.";
    }
    elseif(!filter_var($email, FILTER_VALIDATE_EMAIL))
    {
        $message = "Enter a valid email address.";
    }
    else
    {
        // Prepared Statement
        $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();

        $result = $stmt->get_result();

        if($result->num_rows == 1)
        {
            $user = $result->fetch_assoc();

            if(password_verify($password, $user['password']))
            {
                $_SESSION['user'] = $user['name'];
                header("Location: dashboard.php");
                exit();
            }
            else
            {
                $message = "Invalid Email or Password!";
            }
        }
        else
        {
            $message = "Invalid Email or Password!";
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>

<script>
function validateLogin()
{
    let email = document.forms["loginForm"]["email"].value.trim();
    let password = document.forms["loginForm"]["password"].value;

    if(email == "")
    {
        alert("Email is required.");
        return false;
    }

    let emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    if(!emailPattern.test(email))
    {
        alert("Enter a valid email.");
        return false;
    }

    if(password.length < 6)
    {
        alert("Password must be at least 6 characters.");
        return false;
    }

    return true;
}
</script>

</head>
<body>

<h2>User Login</h2>

<?php
if($message != "")
{
    echo "<p style='color:$messageColor; font-weight:bold;'>$message</p>";
}
?>

<form name="loginForm" method="POST" onsubmit="return validateLogin();">

    <label>Email:</label><br>
    <input type="email" name="email" required><br><br>

    <label>Password:</label><br>
    <input type="password" name="password" required><br><br>

    <button type="submit" name="login">Login</button>

</form>

</body>
</html>