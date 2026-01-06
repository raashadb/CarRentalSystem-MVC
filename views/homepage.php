<?php
require_once 'controllers/CarController.php';

$carController = new CarController();

$filters = [
    'availability_start' => $_GET['availability_start'] ?? null,
    'availability_end' => $_GET['availability_end'] ?? null,
    'transmission' => $_GET['transmission'] ?? null,
    'passengers' => $_GET['passengers'] ?? null,
    'price_min' => $_GET['price_min'] ?? null,
    'price_max' => $_GET['price_max'] ?? null,
];

$cars = $carController->getFilteredCars($filters);
?>

<h1>Browse Cars</h1>

<form method="GET" action="index.php">
    <input type="hidden" name="page" value="home">
    
    <label for="availability_start">Start Date:</label>
    <input type="date" id="availability_start" name="availability_start" value="<?php echo htmlspecialchars($filters['availability_start']); ?>">
    <br>
    
    <label for="availability_end">End Date:</label>
    <input type="date" id="availability_end" name="availability_end" value="<?php echo htmlspecialchars($filters['availability_end']); ?>">
    <br>
    
    <label for="transmission">Transmission:</label>
    <select id="transmission" name="transmission">
        <option value="">--Any--</option>
        <option value="Automatic" <?php echo $filters['transmission'] === 'Automatic' ? 'selected' : ''; ?>>Automatic</option>
        <option value="Manual" <?php echo $filters['transmission'] === 'Manual' ? 'selected' : ''; ?>>Manual</option>
    </select>
    <br>
    
    <label for="passengers">Passengers:</label>
    <input type="number" id="passengers" name="passengers" value="<?php echo htmlspecialchars($filters['passengers']); ?>">
    <br>
    
    <label for="price_min">Min Price (HUF):</label>
    <input type="number" id="price_min" name="price_min" value="<?php echo htmlspecialchars($filters['price_min']); ?>">
    <br>
    
    <label for="price_max">Max Price (HUF):</label>
    <input type="number" id="price_max" name="price_max" value="<?php echo htmlspecialchars($filters['price_max']); ?>">
    <br>
    
    <button type="submit">Filter</button>
</form>

<!-- Car List -->
<div class="car-list">
    <?php if (empty($cars)): ?>
        <p>No cars found matching your criteria.</p>
    <?php else: ?>
        <?php foreach ($cars as $car): ?>
            <div class="car-item">
                <img src="<?php echo htmlspecialchars($car['image_url']); ?>" alt="Car Image" style="width: 200px; height: 150px;">
                <h3><?php echo htmlspecialchars($car['brand'] . ' ' . $car['model']); ?></h3>
                <p>Transmission: <?php echo htmlspecialchars($car['transmission']); ?></p>
                <p>Daily Price: <?php echo htmlspecialchars($car['daily_price']); ?> HUF</p>
                <a href="index.php?page=car_details&id=<?php echo htmlspecialchars($car['id']); ?>">View Details</a>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>
