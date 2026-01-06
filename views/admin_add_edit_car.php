<?php
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    echo "<p>Access denied. Admins only.</p>";
    exit;
}

// add/edit mode
$isEdit = isset($_GET['id']);
$car = [
    'brand' => '',
    'model' => '',
    'year' => '',
    'fuel_type' => '',
    'transmission' => '',
    'passengers' => '',
    'daily_price' => '',
    'image_url' => ''
];

if ($isEdit) {
    require_once 'controllers/CarController.php';
    $carController = new CarController();
    $car = $carController->getCarById($_GET['id']);
    if (!$car) {
        echo "<p>Car not found.</p>";
        exit;
    }
}
?>

<h1><?php echo $isEdit ? 'Edit Car' : 'Add Car'; ?></h1>

<form method="POST" action="index.php?page=admin_save_car">
    <?php if ($isEdit): ?>
        <input type="hidden" name="id" value="<?php echo htmlspecialchars($_GET['id']); ?>">
    <?php endif; ?>
    <label for="brand">Brand:</label>
    <input type="text" id="brand" name="brand" value="<?php echo htmlspecialchars($car['brand']); ?>" required>
    <br>
    <label for="model">Model:</label>
    <input type="text" id="model" name="model" value="<?php echo htmlspecialchars($car['model']); ?>" required>
    <br>

    <label for="year">Year:</label>
    <input type="number" id="year" name="year" value="<?php echo htmlspecialchars($car['year']); ?>" required>
    <br>

    <label for="fuel_type">Fuel Type:</label>
    <select id="fuel_type" name="fuel_type" required>
        <option value="Petrol" <?php echo $car['fuel_type'] === 'Petrol' ? 'selected' : ''; ?>>Petrol</option>
        <option value="Diesel" <?php echo $car['fuel_type'] === 'Diesel' ? 'selected' : ''; ?>>Diesel</option>
        <option value="Electric" <?php echo $car['fuel_type'] === 'Electric' ? 'selected' : ''; ?>>Electric</option>
        <option value="Hybrid" <?php echo $car['fuel_type'] === 'Hybrid' ? 'selected' : ''; ?>>Hybrid</option>
    </select>
    <br>

    <label for="transmission">Transmission:</label>
    <select id="transmission" name="transmission" required>
        <option value="Automatic" <?php echo $car['transmission'] === 'Automatic' ? 'selected' : ''; ?>>Automatic</option>
        <option value="Manual" <?php echo $car['transmission'] === 'Manual' ? 'selected' : ''; ?>>Manual</option>
    </select>
    <br>

    <label for="passengers">Passengers:</label>
    <input type="number" id="passengers" name="passengers" value="<?php echo htmlspecialchars($car['passengers']); ?>" required>
    <br>

    <label for="daily_price">Daily Price (HUF):</label>
    <input type="number" id="daily_price" name="daily_price" value="<?php echo htmlspecialchars($car['daily_price']); ?>" required>
    <br>

    <label for="image_url">Image URL:</label>
    <input type="text" id="image_url" name="image_url" value="<?php echo htmlspecialchars($car['image_url']); ?>" required>
    <br>
    <button type="submit"><?php echo $isEdit ? 'Save Changes' : 'Add Car'; ?></button>
</form>
