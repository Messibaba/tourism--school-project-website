
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tourist Destinations</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>Tourist Destinations in Nigeria</h1>
    <p>Explore amazing places and cultural attractions</p>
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
    <h2>Popular Tourist Attractions</h2>

    <div class="card-container">

        <div class="card">
            <img src="images/Fair_weather_clouds_on_Obudu_mountains.jpg" alt="Obudu Mountain Resort">
            <h3>Obudu Mountain Resort</h3>
            <p>
                Obudu Mountain Resort is located in Cross River State and is known for
                its cool weather, cable car, and beautiful mountain views.
            </p>
            <p><strong>Price:</strong> ₦50,000</p>
            <a href="booking.php?destination=Obudu Mountain Resort" class="book-btn">Book Now</a>
        </div>

        <div class="card">
            <img src="images/zuma.jpg" alt="Zuma Rock">
            <h3>Zuma Rock</h3>
            <p>
                Zuma Rock is one of Nigeria’s most famous landmarks, located near Abuja
                and often called the Gateway to Abuja.
            </p>
            <p><strong>Price:</strong> ₦20,000</p>
            <a href="booking.php?destination=Zuma%20Rock" class="book-btn">Book Now</a>
        </div>

        <div class="card">
            <img src="images/Yankari_Game_Reserve.jpg" alt="Yankari National Park">
            <h3>Yankari National Park</h3>
            <p>
                Yankari National Park in Bauchi State is popular for wildlife viewing,
                natural warm springs, and adventurous tourism.
            </p>
            <p><strong>Price:</strong> ₦40,000</p>
            <a href="booking.php?destination=Yankari%20National%20Park" class="book-btn">Book Now</a>
        </div>

        <div class="card">
            <img src="images/Stair_case_at_Olumo_rock,_Abeokuta.jpg" alt="Olumo Rock">
            <h3>Olumo Rock</h3>
            <p>
                Olumo Rock is a historic site in Abeokuta, Ogun State, known for its
                cultural importance and scenic rock formations.
            </p>
            <p><strong>Price:</strong> ₦15,000</p>
            <a href="booking.php?destination=Olumo%20Rock" class="book-btn">Book Now</a>
        </div>

    </div>
</section>

<footer>
    <p>© 2026 Nigeria Tourism Promotion Website</p>
</footer>

</body>
</html>