<?php
include 'db.php';

$message = "";
$messageColor = "red";

$id = $_GET['id'];

// Get user details using prepared statement
$stmt = $conn->prepare("SELECT * FROM users WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

if(isset($_POST['update']))
{
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $gender = isset($_POST['gender']) ? $_POST['gender'] : "";
    $city = trim($_POST['city']);

    // Server-side Validation
    if(empty($name) || empty($email) || empty($phone) || empty($gender) || empty($city))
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
    elseif(!preg_match("/^[0-9]{10}$/", $phone))
    {
        $message = "Phone number must be exactly 10 digits!";
    }
    else
    {
        $update = $conn->prepare("UPDATE users SET name=?, email=?, phone=?, gender=?, city=? WHERE id=?");
        $update->bind_param("sssssi", $name, $email, $phone, $gender, $city, $id);

        if($update->execute())
        {
            header("Location: manage_users.php");
            exit();
        }
        else
        {
            $message = "Update failed. Please try again.";
        }

        $update->close();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit User</title>

<script>
function validateForm()
{
    let name = document.forms["editForm"]["name"].value.trim();
    let email = document.forms["editForm"]["email"].value.trim();
    let phone = document.forms["editForm"]["phone"].value.trim();
    let city = document.forms["editForm"]["city"].value.trim();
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

<h2>Edit User</h2>

<?php
if($message != "")
{
    echo "<p style='color:$messageColor;font-weight:bold;'>$message</p>";
}
?>

<form name="editForm" method="POST" onsubmit="return validateForm();">

Name:<br>
<input type="text" name="name" value="<?php echo $row['name']; ?>" required><br><br>

Email:<br>
<input type="email" name="email" value="<?php echo $row['email']; ?>" required><br><br>

Phone:<br>
<input type="text" name="phone" maxlength="10" value="<?php echo $row['phone']; ?>" required><br><br>

Gender:<br>

<input type="radio" name="gender" value="Male" <?php if($row['gender']=="Male") echo "checked"; ?>> Male

<input type="radio" name="gender" value="Female" <?php if($row['gender']=="Female") echo "checked"; ?>> Female

<br><br>

City:<br>
<input type="text" name="city" value="<?php echo $row['city']; ?>" required><br><br>

<button type="submit" name="update">Update</button>

</form>

</body>
</html>