<?php
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    echo "<p>Access denied. Admins only.</p>";
    exit;
}

require_once 'controllers/CarController.php';
require_once 'controllers/BookingController.php';

$carController = new CarController();
$bookingController = new BookingController();

//cars and bookings
$cars = $carController->getAllCars();
$bookings = $bookingController->getAllBookings();
?>

<h1>Admin Panel</h1>

<h2>Manage Cars</h2>

<a href="index.php?page=admin_add_car" class="button">Add New Car</a>

<table>
    <tr>
        <th>ID</th>
        <th>Brand</th>
        <th>Model</th>
        <th>Year</th>
        <th>Transmission</th>
        <th>Daily Price</th>
        <th>Actions</th>
    </tr>
    <?php foreach ($cars as $car): ?>
        <tr>
            <td><?php echo htmlspecialchars($car['id']); ?></td>
            <td><?php echo htmlspecialchars($car['brand']); ?></td>
            <td><?php echo htmlspecialchars($car['model']); ?></td>
            <td><?php echo htmlspecialchars($car['year']); ?></td>
            <td><?php echo htmlspecialchars($car['transmission']); ?></td>
            <td><?php echo htmlspecialchars($car['daily_price']); ?> HUF</td>
            <td>
                <a href="index.php?page=edit_car&id=<?php echo $car['id']; ?>">Edit</a> |
                <a href="index.php?page=delete_car&id=<?php echo $car['id']; ?>">Delete</a>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

<h2>Manage Bookings</h2>
<table>
    <tr>
        <th>ID</th>
        <th>User</th>
        <th>Car</th>
        <th>Start Date</th>
        <th>End Date</th>
        <th>Status</th>
        <th>Actions</th>
    </tr>
    <?php if (empty($bookings)): ?>
        <tr>
            <td colspan="7">No bookings found.</td>
        </tr>
    <?php else: ?>
        <?php foreach ($bookings as $booking): ?>
            <tr>
                <td><?php echo htmlspecialchars($booking['id']); ?></td>
                <td><?php echo htmlspecialchars($booking['user_name']); ?></td>
                <td><?php echo htmlspecialchars($booking['car_name']); ?></td>
                <td><?php echo htmlspecialchars($booking['start_date']); ?></td>
                <td><?php echo htmlspecialchars($booking['end_date']); ?></td>
                <td><?php echo htmlspecialchars($booking['status']); ?></td>
                <td>
                    <a href="index.php?page=delete_booking&id=<?php echo $booking['id']; ?>">Delete</a>
                </td>
            </tr>
        <?php endforeach; ?>
    <?php endif; ?>
</table>
