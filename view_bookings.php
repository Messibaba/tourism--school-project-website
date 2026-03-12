
<?php
include __DIR__ . "/db_connect.php";

$sql = "SELECT * FROM bookings ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Bookings</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>All Tour Bookings</h1>
    <p>List of users who booked a tour</p>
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
    <h2>Booking Records</h2>

    <?php
    if(mysqli_num_rows($result) > 0){
        echo "<table>";
        echo "<tr>
                <th>ID</th>
                <th>Full Name</th>
                <th>Email</th>
                <th>Destination</th>
                <th>Tour Date</th>
                <th>Payment Status</th>
                <th>Action</th>
              </tr>";

        while($row = mysqli_fetch_assoc($result)){
            echo "<tr>";
            echo "<td>" . $row["id"] . "</td>";
            echo "<td>" . $row["name"] . "</td>";
            echo "<td>" . $row["email"] . "</td>";
            echo "<td>" . $row["destination"] . "</td>";
            echo "<td>" . $row["tour_date"] . "</td>";

            if($row["payment_status"] == "Paid"){
                echo "<td><span class='paid'>Paid</span></td>";
                echo "<td><span class='done'>Completed</span></td>";
            } else {
                echo "<td><span class='pending'>Pending</span></td>";
                echo "<td><a class='pay-btn' href='payment.php?id=" . $row["id"] . "&destination=" . urlencode($row["destination"]) . "'>Pay Now</a></td>";
            }

            echo "</tr>";
        }

        echo "</table>";
    } else {
        echo "<p>No bookings found.</p>";
    }
    ?>
</section>

<footer>
    <p>© 2026 Nigeria Tourism Promotion Website</p>
</footer>

</body>
</html>