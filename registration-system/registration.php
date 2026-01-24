<?php
// Initialize variables
$name = $email = "";
$password = $confirm_password = "";

$nameErr = $emailErr = $passwordErr = $confirmPasswordErr = "";
$successMsg = "";

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // NAME VALIDATION
    if (empty($_POST["name"])) {
        $nameErr = "Name is required";
    } else {
        $name = trim($_POST["name"]);
    }

    // EMAIL VALIDATION
    if (empty($_POST["email"])) {
        $emailErr = "Email is required";
    } else {
        $email = trim($_POST["email"]);
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $emailErr = "Invalid email format";
        }
    }

    // PASSWORD VALIDATION
    if (empty($_POST["password"])) {
        $passwordErr = "Password is required";
    } else {
        $password = $_POST["password"];
        if (strlen($password) < 6) {
            $passwordErr = "Minimum 6 characters required";
        } elseif (!preg_match("/[@#$%^&*]/", $password)) {
            $passwordErr = "At least one special character required";
        }
    }

    // CONFIRM PASSWORD VALIDATION
    if (empty($_POST["confirm_password"])) {
        $confirmPasswordErr = "Confirm password is required";
    } else {
        $confirm_password = $_POST["confirm_password"];
        if ($password !== $confirm_password) {
            $confirmPasswordErr = "Passwords do not match";
        }
    }

    // IF NO ERRORS → PROCESS DATA
    if (
        empty($nameErr) &&
        empty($emailErr) &&
        empty($passwordErr) &&
        empty($confirmPasswordErr)
    ) {

        $file = "users.json";

        // Ensure JSON file exists
        if (!file_exists($file)) {
            file_put_contents($file, json_encode([]));
        }

        // Read JSON data
        $data = file_get_contents($file);
        $users = json_decode($data, true);

        // Handle JSON read error
        if (!is_array($users)) {
            $users = [];
        }

        // Hash password
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // New user array
        $newUser = [
            "name" => $name,
            "email" => $email,
            "password" => $hashedPassword
        ];

        // Add user and save
        $users[] = $newUser;

        if (file_put_contents($file, json_encode($users, JSON_PRETTY_PRINT))) {
            $successMsg = "Registration successful!";
            $name = $email = ""; // clear fields
        } else {
            $passwordErr = "Error saving user data.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Registration</title>

</head>
<body>

<h2>User Registration</h2>

<?php if (!empty($successMsg)) : ?>
    <div style="color:green;"><?php echo $successMsg; ?></div>
<?php endif; ?>

<form method="POST" action="">

    <label>Name:</label><br>
    <input type="text" name="name" value="<?php echo htmlspecialchars($name); ?>">
    <span style="color:red;"><?php echo $nameErr; ?></span><br><br>

    <label>Email:</label><br>
    <input type="email" name="email" value="<?php echo htmlspecialchars($email); ?>">
    <span style="color:red;"><?php echo $emailErr; ?></span><br><br>

    <label>Password:</label><br>
    <input type="password" name="password">
    <span style="color:red;"><?php echo $passwordErr; ?></span><br><br>

    <label>Confirm Password:</label><br>
    <input type="password" name="confirm_password">
    <span style="color:red;"><?php echo $confirmPasswordErr; ?></span><br><br>

    <input type="submit" value="Register">

</form>

</body>
</html>
