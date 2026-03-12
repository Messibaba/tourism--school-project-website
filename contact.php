
<?php
include __DIR__ . "/db_connect.php";

$message = "";

if(isset($_GET["success"])){
    $message = "<div class='success'>Your message has been sent successfully!</div>";
}

if(isset($_POST["send"])){

    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $message_text = trim($_POST["message"]);

    if(!empty($name) && !empty($email) && !empty($message_text)){

        $sql = "INSERT INTO messages (name, email, message)
                VALUES ('$name', '$email', '$message_text')";

        if(mysqli_query($conn, $sql)){
            header("Location: contact.php?success=1");
            exit();
        } else {
            $message = "<div class='error'>Error saving message: " . mysqli_error($conn) . "</div>";
        }

    } else {
        $message = "<div class='error'>Please fill in all fields.</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>Contact Us</h1>
    <p>Get in touch with Nigeria Tourism Promotion Website</p>
</header>

<nav>
    <a href="index.php">Home</a>
    <a href="about.php">About</a>
    <a href="destinations.php">Destinations</a>
    <a href="booking.php">Book a Tour</a>
    <a href="view_bookings.php">View Bookings</a>
    <a href="contact.php">Contact</a>
</nav>

<section>
    <h2>Contact Information</h2>
    <p><strong>Phone:</strong> +234 800 123 4567</p>
    <p><strong>Email:</strong> info@nigeriatourism.com</p>
    <p><strong>Address:</strong> Tourism Promotion Office, Abuja, Nigeria</p>
</section>

<section>
    <h2>Send Us a Message</h2>

    <?php
    if(!empty($message)){
        echo $message;
    }
    ?>

    <form action="contact.php" method="post">
        <label>Full Name:</label><br>
        <input type="text" name="name" required><br><br>

        <label>Email Address:</label><br>
        <input type="email" name="email" required><br><br>

        <label>Message:</label><br>
        <textarea name="message" rows="6" required></textarea><br><br>

        <input type="submit" name="send" value="Send Message">
    </form>
</section>

<footer>
    <p>© 2026 Nigeria Tourism Promotion Website</p>
</footer>

</body>
</html>