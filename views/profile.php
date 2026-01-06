<?php
if (!isset($_SESSION['user'])) {
    echo "<p>You must be logged in to view this page.</p>";
    exit;
}

require_once 'controllers/BookingController.php';
$bookingController = new BookingController();

$userId = $_SESSION['user']['id'];
$bookings = $bookingController->getUserBookings($userId);

?>

<h1>Welcome, <?php echo htmlspecialchars($_SESSION['user']['full_name']); ?>!</h1>
<p>Email: <?php echo htmlspecialchars($_SESSION['user']['email']); ?></p>

<h2>Your Booking History</h2>
<table>
    <tr>
        <th>Car</th>
        <th>Start Date</th>
        <th>End Date</th>
        <th>Status</th>
    </tr>
    <?php if (empty($bookings)): ?>
        <tr>
            <td colspan="4">No bookings found.</td>
        </tr>
    <?php else: ?>
        <?php foreach ($bookings as $booking): ?>
            <tr>
                <td><?php echo htmlspecialchars($booking['car_name']); ?></td>
                <td><?php echo htmlspecialchars($booking['start_date']); ?></td>
                <td><?php echo htmlspecialchars($booking['end_date']); ?></td>
                <td><?php echo htmlspecialchars($booking['status']); ?></td>
            </tr>
        <?php endforeach; ?>
    <?php endif; ?>
</table>

<!-- loggout -->
<form method="POST" action="index.php?page=logout">
    <button type="submit" name="logout">Logout</button>
</form>
