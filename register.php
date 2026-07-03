<?php
include 'db.php';

$message = "";
$messageColor = "red";

if(isset($_POST['register']))
{
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $phone = trim($_POST['phone']);
    $gender = isset($_POST['gender']) ? $_POST['gender'] : "";
    $city = trim($_POST['city']);

    // Server-side Validation
    if(empty($name) || empty($email) || empty($password) || empty($phone) || empty($gender) || empty($city))
    {
        $message = "All fields are required!";
    }
    elseif(strlen($name) < 3)
    {
        $message = "Name must be at least 3 characters!";
    }
    elseif(!filter_var($email, FILTER_VALIDATE_EMAIL))
    {
        $message = "Invalid email format!";
    }
    elseif(strlen($password) < 6)
    {
        $message = "Password must be at least 6 characters!";
    }
    elseif(!preg_match("/^[0-9]{10}$/", $phone))
    {
        $message = "Phone number must be exactly 10 digits!";
    }
    else
    {
        // Check Duplicate Email
        $check = $conn->prepare("SELECT id FROM users WHERE email=?");
        $check->bind_param("s", $email);
        $check->execute();
        $result = $check->get_result();

        if($result->num_rows > 0)
        {
            $message = "Email already registered!";
        }
        else
        {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $conn->prepare("INSERT INTO users(name,email,password,phone,gender,city) VALUES(?,?,?,?,?,?)");
            $stmt->bind_param("ssssss", $name, $email, $hashedPassword, $phone, $gender, $city);

            if($stmt->execute())
            {
                $message = "Registration Successful!";
                $messageColor = "green";
            }
            else
            {
                $message = "Something went wrong. Please try again.";
            }

            $stmt->close();
        }

        $check->close();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Registration</title>

<script>
function validateForm()
{
    let name = document.forms["registerForm"]["name"].value.trim();
    let email = document.forms["registerForm"]["email"].value.trim();
    let password = document.forms["registerForm"]["password"].value;
    let phone = document.forms["registerForm"]["phone"].value.trim();
    let city = document.forms["registerForm"]["city"].value.trim();

    let gender = document.querySelector('input[name="gender"]:checked');

    if(name.length < 3)
    {
        alert("Name must be at least 3 characters.");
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

    if(!/^[0-9]{10}$/.test(phone))
    {
        alert("Phone number must be exactly 10 digits.");
        return false;
    }

    if(gender == null)
    {
        alert("Please select your gender.");
        return false;
    }

    if(city == "")
    {
        alert("City cannot be empty.");
        return false;
    }

    return true;
}
</script>

</head>
<body>

<h2>User Registration</h2>

<?php
if($message != "")
{
    echo "<p style='color:$messageColor; font-weight:bold;'>$message</p>";
}
?>

<form name="registerForm" method="POST" onsubmit="return validateForm();">

    Name:<br>
    <input type="text" name="name" required><br><br>

    Email:<br>
    <input type="email" name="email" required><br><br>

    Password:<br>
    <input type="password" name="password" required><br><br>

    Phone:<br>
    <input type="text" name="phone" maxlength="10" required><br><br>

    Gender:<br>
    <input type="radio" name="gender" value="Male"> Male
    <input type="radio" name="gender" value="Female"> Female
    <br><br>

    City:<br>
    <input type="text" name="city" required><br><br>

    <button type="submit" name="register">Register</button>

</form>

</body>
</html>