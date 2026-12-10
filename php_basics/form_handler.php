
<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Collect and sanitise input
    $name = trim($_POST["username"] ?? "");
    $email = trim($_POST["email"] ?? "");

    // Validation
    $errors = [];

    if (empty($name)) {
        $errors[] = "Name is required.";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Enter a valid email address.";
    }

    // Store valid username in session
    if (empty($errors)) {
        $_SESSION["username"] = $name;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Form Result</title>
</head>
<body>

    <h1>Form Submission Result</h1>

    <?php if (!empty($errors)) { ?>

        <h3>Errors:</h3>

        <?php foreach ($errors as $error) { ?>
            <p><?php echo htmlspecialchars($error); ?></p>
        <?php } ?>

    <?php } else { ?>

        <h3>Form Submitted Successfully!</h3>

        <p>
            Name:
            <?php echo htmlspecialchars($name); ?>
        </p>

        <p>
            Email:
            <?php echo htmlspecialchars($email); ?>
        </p>

        <p>
            Welcome,
            <?php echo htmlspecialchars($_SESSION["username"]); ?>
        </p>

    <?php } ?>

    <a href="index.php">Go Back</a>

</body>
</html>
