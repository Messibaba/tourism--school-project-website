
<?php
include __DIR__ . "/db_connect.php";

$message = "";
$showForm = false;

$booking_id = 0;
$name = "";
$email = "";
$destination = "";
$amount = 0;
$payment_status = "";

if(isset($_GET["id"])){

    $booking_id = $_GET["id"];

    $sql = "SELECT * FROM bookings WHERE id = '$booking_id'";
    $result = mysqli_query($conn, $sql);

    if(mysqli_num_rows($result) > 0){
        $row = mysqli_fetch_assoc($result);

        $name = $row["name"];
        $email = $row["email"];
        $destination = $row["destination"];
        $payment_status = $row["payment_status"];

        if($destination == "Obudu Mountain Resort"){
            $amount = 50000;
        }
        elseif($destination == "Zuma Rock"){
            $amount = 20000;
        }
        elseif($destination == "Yankari National Park"){
            $amount = 40000;
        }
        elseif($destination == "Olumo Rock"){
            $amount = 15000;
        }

        if($payment_status == "Paid"){
            $message = "<div class='success'>This booking has already been paid for.</div>";
            $showForm = false;
        } else {
            $showForm = true;
        }

    } else {
        $message = "<div class='error'>Booking not found.</div>";
    }

} else {
    $message = "<div class='error'>No booking selected. Please book a tour first.</div>";
}

if(isset($_POST["pay"])){

    $booking_id = $_POST["booking_id"];

    $update = "UPDATE bookings SET payment_status='Paid' WHERE id='$booking_id'";

    if(mysqli_query($conn, $update)){
        $message = "<div class='success'>Payment successful! Your tour has been confirmed.</div>";
        $showForm = false;
    } else {
        $message = "<div class='error'>Payment update failed: " . mysqli_error($conn) . "</div>";
        $showForm = true;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Page</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>Payment Page</h1>
    <p>Complete your payment to confirm your booking</p>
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
    <h2>Tour Payment Details</h2>

    <?php
    if(!empty($message)){
        echo $message;
    }
    ?>

    <?php if($showForm){ ?>
        <h3>Booking ID: <?php echo $booking_id; ?></h3>
        <h3>Full Name: <?php echo $name; ?></h3>
        <h3>Email: <?php echo $email; ?></h3>
        <h3>Destination: <?php echo $destination; ?></h3>
        <h3>Amount to Pay: ₦<?php echo $amount; ?></h3>

        <form action="payment.php?id=<?php echo $booking_id; ?>" method="post">
            <input type="hidden" name="booking_id" value="<?php echo $booking_id; ?>">

            <label>Card Number:</label><br>
            <input type="text" name="cardnumber" required><br><br>

            <input type="submit" name="pay" value="Pay Now">
        </form>
    <?php } ?>
</section>

<footer>
    <p>© 2026 Nigeria Tourism Promotion Website</p>
</footer>

</body>
</html>