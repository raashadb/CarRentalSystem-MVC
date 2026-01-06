<?php
require_once 'controllers/CarController.php';

if (!isset($_GET['id'])) {
    echo "<p>Car ID not specified.</p>";
    exit;
}

$carId = $_GET['id'];
$carController = new CarController();
$car = $carController->getCarById($carId);

if (!$car) {
    echo "<p>Car not found.</p>";
    exit;
}
?>

<h1>Car Details</h1>

<div class="car-details">
    <img src="<?php echo htmlspecialchars($car['image_url']); ?>" alt="Car Image" style="width: 300px; height: 200px;">
    <h2><?php echo htmlspecialchars($car['brand'] . ' ' . $car['model']); ?></h2>
    <p>Year: <?php echo htmlspecialchars($car['year']); ?></p>
    <p>Fuel Type: <?php echo htmlspecialchars($car['fuel_type']); ?></p>
    <p>Transmission: <?php echo htmlspecialchars($car['transmission']); ?></p>
    <p>Passengers: <?php echo htmlspecialchars($car['passengers']); ?></p>
    <p>Daily Price: <?php echo htmlspecialchars($car['daily_price']); ?> HUF</p>

    <?php if (isset($_SESSION['user'])): ?>
        <h3>Book This Car</h3>
        <form method="POST" action="index.php?page=car_details&id=<?php echo htmlspecialchars($carId); ?>">
            <label for="start_date">Start Date:</label>
            <input type="date" id="start_date" name="start_date" required>
            <br>
            <label for="end_date">End Date:</label>
            <input type="date" id="end_date" name="end_date" required>
            <br>
            <button type="submit" name="book">Book Now</button>
        </form>
    <?php else: ?>
        <p>You must <a href="index.php?page=login">log in</a> to book a car.</p>
    <?php endif; ?>
</div>