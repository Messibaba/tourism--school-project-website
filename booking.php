
<?php
include __DIR__ . "/db_connect.php";

$message = "";

$selected_destination = "";

if(isset($_GET["destination"])){
    $selected_destination = $_GET["destination"];
}

if(isset($_POST["book"])){

    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $destination = trim($_POST["destination"]);
    $tour_date = trim($_POST["tour_date"]);

    if(!empty($name) && !empty($email) && !empty($destination) && !empty($tour_date)){

        // Check if the same booking already exists
        $check_sql = "SELECT * FROM bookings 
                      WHERE email = '$email' 
                      AND destination = '$destination' 
                      AND tour_date = '$tour_date'";

        $check_result = mysqli_query($conn, $check_sql);

        if(mysqli_num_rows($check_result) > 0){

            $message = "<div class='error'>You have already booked this destination for this date.</div>";

        } else {

            $sql = "INSERT INTO bookings (name, email, destination, tour_date, payment_status)
                    VALUES ('$name', '$email', '$destination', '$tour_date', 'Pending')";

            if(mysqli_query($conn, $sql)){

                $booking_id = mysqli_insert_id($conn);
                header("Location: payment.php?id=" . $booking_id);
                exit();

            } else {
                $message = "<div class='error'>Database error: " . mysqli_error($conn) . "</div>";
            }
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
    <title>Book a Tour</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>Book a Tour</h1>
    <p>Fill in your details to reserve a tour</p>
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
    <h2>Tour Booking Form</h2>

    <?php
    if(!empty($message)){
        echo $message;
    }
    ?>

    <form action="booking.php" method="post">
        <label>Full Name:</label><br>
        <input type="text" name="name" required><br><br>

        <label>Email Address:</label><br>
        <input type="email" name="email" required><br><br>

        <label>Select Destination:</label><br>
        <select name="destination" required>
            <option value="">--Choose Destination--</option>
            <option value="Obudu Mountain Resort" <?php if($selected_destination == "Obudu Mountain Resort") echo "selected"; ?>>Obudu Mountain Resort</option>
            <option value="Zuma Rock" <?php if($selected_destination == "Zuma Rock") echo "selected"; ?>>Zuma Rock</option>
            <option value="Yankari National Park" <?php if($selected_destination == "Yankari National Park") echo "selected"; ?>>Yankari National Park</option>
            <option value="Olumo Rock" <?php if($selected_destination == "Olumo Rock") echo "selected"; ?>>Olumo Rock</option>
        </select><br><br>

        <label>Tour Date:</label><br>
        <input type="date" name="tour_date" required><br><br>

        <input type="submit" name="book" value="Book Now">
    </form>
</section>

<footer>
    <p>© 2026 Nigeria Tourism Promotion Website</p>
</footer>

</body>
</html>