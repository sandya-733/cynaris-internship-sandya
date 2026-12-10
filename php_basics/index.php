
<?php
session_start();

// Variables
$name = "Sandya";
$age = 20;
$course = "Computer Science";

// Array
$subjects = ["PHP", "HTML", "CSS", "JavaScript"];

// GET superglobal
$search = $_GET["search"] ?? "No search entered";

// Session
$_SESSION["username"] = $name;
?>

<!DOCTYPE html>
<html>
<head>
    <title>PHP Fundamentals</title>
</head>
<body>

    <h1>PHP Basics</h1>

    <h2>Variables</h2>
    <p>Name: <?php echo htmlspecialchars($name); ?></p>
    <p>Age: <?php echo $age; ?></p>
    <p>Course: <?php echo htmlspecialchars($course); ?></p>

    <h2>Conditional Statement</h2>

    <?php
    if ($age >= 18) {
        echo "You are eligible.";
    } else {
        echo "You are not eligible.";
    }
    ?>

    <h2>Arrays and Loops</h2>

    <ul>
        <?php
        foreach ($subjects as $subject) {
            echo "<li>" . htmlspecialchars($subject) . "</li>";
        }
        ?>
    </ul>

    <h2>GET Superglobal</h2>

    <form method="GET">
        <input type="text" name="search" placeholder="Enter search">
        <button type="submit">Search</button>
    </form>

    <p>Search: <?php echo htmlspecialchars($search); ?></p>

    <h2>POST Form Handling</h2>

    <form action="form_handler.php" method="POST">
        <label>Name:</label>
        <input type="text" name="username" required>

        <br><br>

        <label>Email:</label>
        <input type="email" name="email" required>

        <br><br>

        <button type="submit">Submit</button>
    </form>

</body>
</html>
