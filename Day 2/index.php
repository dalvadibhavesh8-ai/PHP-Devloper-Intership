<?php
// Initialize variables
$name = "";
$email = "";
$phone = "";
$password = "";

$errors = [];
$success = "";

// GET Method
if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET["check"])) 
    {

       $getName = trim($_GET["name"] ?? "");

       if ($getName === "")
        {
         $errors[] = "Name is required in GET request.";
        }
        else
        {
          $success = "GET request received successfully!";
        }
    }

// POST Method
if ($_SERVER["REQUEST_METHOD"] == "POST")
    {
    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $password = $_POST["password"] ?? "";
    // Name validation
    if ($name === "") 
    {
        $errors[] = "Full Name is required.";
    }
     elseif (!preg_match("/^[a-zA-Z ]+$/", $name))
    {
        $errors[] = "Please enter a valid name.";
    }

    // Email validation
    if ($email === "") {
        $errors[] = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email address.";
    }

    // Phone validation
    if ($phone === "") {
        $errors[] = "Phone number is required.";
    } elseif (!preg_match("/^[0-9]{10}$/", $phone)) {
        $errors[] = "Phone number must contain exactly 10 digits.";
    }

    // Password validation
    if ($password === "") {
        $errors[] = "Password is required.";
    } elseif (strlen($password) < 6) {
        $errors[] = "Password must contain at least 6 characters.";
    }

    // Successful registration
    if (empty($errors)) {

        $success = "Registration completed successfully!";

        // Clear all fields
        $name = "";
        $email = "";
        $phone = "";
        $password = "";

    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>PHP Registration Form</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #dbeafe, #ede9fe);
            margin: 0;
            padding: 30px 15px;
        }

        .container {
            max-width: 450px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 20px #0002;
        }

        h2 {
            text-align: center;
            color: #333;
        }

        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 12px;
            margin-top: 7px;
            border: 1px solid #ccc;
            border-radius: 7px;
        }

        button {
            width: 100%;
            padding: 12px;
            margin-top: 20px;
            border: none;
            border-radius: 7px;
            background: #4f46e5;
            color: white;
            font-size: 16px;
            cursor: pointer;
        }

        button:hover {
            background: #3730a3;
        }

        .error {
            background: #fee2e2;
            color: #b91c1c;
            padding: 10px;
            border-radius: 7px;
            margin-bottom: 10px;
        }

        .success {
            background: #dcfce7;
            color: #166534;
            padding: 12px;
            border-radius: 7px;
            margin-bottom: 15px;
        }

        .get-section {
            border-top: 1px solid #ddd;
            margin-top: 25px;
            padding-top: 15px;
        }
    </style>

</head>

<body>

<div class="container">

    <h2>Registration Form</h2>

    <!-- Error Messages -->
    <?php if (!empty($errors)): ?>

        <?php foreach ($errors as $error): ?>

            <div class="error">
                <?php echo htmlspecialchars($error); ?>
            </div>

        <?php endforeach; ?>

    <?php endif; ?>

    <!-- Success Message -->
    <?php if (!empty($success)): ?>

        <div class="success">
            <?php echo htmlspecialchars($success); ?>
        </div>

    <?php endif; ?>


    <!-- POST Registration Form -->

    <form method="POST" action="">

        <label>Full Name</label>

        <input
            type="text"
            name="name"
            value="<?php echo htmlspecialchars($name); ?>"
            placeholder="Enter your name"
            required
        >

        <label>Email Address</label>

        <input
            type="email"
            name="email"
            value="<?php echo htmlspecialchars($email); ?>"
            placeholder="Enter your email"
            required
        >

        <label>Phone Number</label>

        <input
            type="text"
            name="phone"
            value="<?php echo htmlspecialchars($phone); ?>"
            placeholder="Enter 10 digit phone number"
            required
        >

        <label>Password</label>

        <input
            type="password"
            name="password"
            placeholder="Enter password"
            required
        >

        <button type="submit">
            Register Now
        </button>

    </form>


    <!-- GET Method Form -->

    <div class="get-section">

        <h3>GET Method Testing</h3>

        <form method="GET" action="">

            <label>Enter Your Name</label>

            <input
                type="text"
                name="name"
                placeholder="Enter name"
                required
            >

            <button type="submit" name="check" value="1">
                Submit Using GET
            </button>

        </form>

    </div>

</div>

</body>
</html>
