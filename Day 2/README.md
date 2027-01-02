# Forms and Input Validation Using PHP

## 1. Project Title
**Registration Form Using GET and POST with Server-Side Validation**

## 2. Project Description

This project is developed using PHP, HTML, and CSS. It contains a user registration form that accepts user information through GET and POST methods.

Server-side validation is implemented to check required fields, validate email addresses, and verify phone numbers. Error messages are displayed when users enter invalid information.

The `htmlspecialchars()` function is used to escape output and help prevent Cross-Site Scripting (XSS) attacks.

## 3. Objectives

- Create a user registration form.
- Understand GET and POST methods in PHP.
- Validate required input fields.
- Validate email addresses.
- Validate 10-digit phone numbers.
- Display appropriate error messages.
- Use `htmlspecialchars()` for safe output.
- Understand server-side form validation.

## 4. Technologies Used

- PHP
- HTML5
- CSS3
- XAMPP Server
- Visual Studio Code
- Web Browser

## 5. Project Structure

```text
registration_project/
│
└── index.php
```

## 6. Form Fields

The registration form contains the following fields:

1. Full Name
2. Email Address
3. Phone Number
4. Password

It also contains a separate GET method form for testing GET requests.

## 7. GET Method

The GET method sends form data through the URL.

**PHP Example:**

```php
if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET["check"])) {

    $name = trim($_GET["name"] ?? "");

    if ($name === "") {
        $errors[] = "Name is required.";
    } else {
        $success = "GET request received successfully!";
    }
}
```

## 8. POST Method

The POST method sends form data in the HTTP request body instead of displaying it in the URL.

**PHP Example:**

```php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $password = $_POST["password"] ?? "";
}
```

## 9. Server-Side Validation

### Name Validation

Checks whether the name field is empty and contains valid characters.

```php
if ($name === "") {
    $errors[] = "Full Name is required.";
} elseif (!preg_match("/^[a-zA-Z ]+$/", $name)) {
    $errors[] = "Please enter a valid name.";
}
```

### Email Validation

Checks whether the email address is valid.

```php
if ($email === "") {
    $errors[] = "Email is required.";
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Please enter a valid email address.";
}
```

### Phone Validation

Checks whether the phone number contains exactly 10 digits.

```php
if ($phone === "") {
    $errors[] = "Phone number is required.";
} elseif (!preg_match("/^[0-9]{10}$/", $phone)) {
    $errors[] = "Phone number must contain exactly 10 digits.";
}
```

### Password Validation

Checks whether the password contains at least 6 characters.

```php
if ($password === "") {
    $errors[] = "Password is required.";
} elseif (strlen($password) < 6) {
    $errors[] = "Password must contain at least 6 characters.";
}
```

## 10. Output Security Using htmlspecialchars()

The `htmlspecialchars()` function converts special HTML characters into safe HTML entities.

**Example:**

```php
echo htmlspecialchars($name);
```

It helps protect the application against Cross-Site Scripting (XSS) when displaying user-provided data.

## 11. Error and Success Messages

The project displays error messages when the user enters invalid information.

If all validation conditions are satisfied, the following success message is displayed:

**Registration completed successfully!**

## 12. How to Run the Project

1. Install XAMPP on your computer.
2. Start Apache from the XAMPP Control Panel.
3. Open the `htdocs` folder.
4. Create a folder named `registration_project`.
5. Create an `index.php` file inside the folder.
6. Paste the PHP registration form code.
7. Save the file.
8. Open your browser.
9. Enter the following URL:

```text
http://localhost/registration_project/
```

10. Test the registration form using valid and invalid information.

## 13. Testing and Expected Results

| Test Case | Expected Result |
|---|---|
| Empty Name | Name required error |
| Invalid Email | Invalid email error |
| Invalid Phone | Phone number error |
| Short Password | Password length error |
| Valid Information | Success message |
| Empty GET Name | GET validation error |
| Valid GET Name | GET success message |

## 14. Learning Outcomes

After completing this project, I learned:

- How to create registration forms using PHP.
- How to use GET and POST methods.
- How to receive and process form data.
- How to perform server-side validation.
- How to validate email and phone numbers.
- How to display error and success messages.
- How to use `htmlspecialchars()` for secure output.
- How to run PHP projects using XAMPP.

## 15. Conclusion

This project helped me understand PHP form handling and server-side input validation. I learned how to accept user information, validate form fields, display error messages, and escape output using `htmlspecialchars()`.

The project provides a basic foundation for developing secure and user-friendly registration systems using PHP.

