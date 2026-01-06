<?php
require_once 'config/database.php';

class BookingController {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    public function createBooking($userId, $carId, $startDate, $endDate) {
        // check for bookings
        $query = "SELECT * FROM bookings 
                  WHERE car_id = :car_id 
                  AND NOT (:end_date < start_date OR :start_date > end_date)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':car_id', $carId);
        $stmt->bindParam(':start_date', $startDate);
        $stmt->bindParam(':end_date', $endDate);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            return "This car is already booked for the selected dates.";
        }

        // new booking
        $query = "INSERT INTO bookings (user_id, car_id, start_date, end_date, status) 
                  VALUES (:user_id, :car_id, :start_date, :end_date, 'Pending')";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $userId);
        $stmt->bindParam(':car_id', $carId);
        $stmt->bindParam(':start_date', $startDate);
        $stmt->bindParam(':end_date', $endDate);

        if ($stmt->execute()) {
            return "Booking successful!";
        } else {
            return "Failed to create booking.";
        }
    }

    public function getUserBookings($userId) {
        $query = "SELECT bookings.id, cars.brand AS car_name, bookings.start_date, bookings.end_date, bookings.status
                  FROM bookings
                  JOIN cars ON bookings.car_id = cars.id
                  WHERE bookings.user_id = :user_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $userId);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function getAllBookings() {
        $query = "SELECT bookings.id, users.full_name AS user_name, cars.brand AS car_name, 
                         bookings.start_date, bookings.end_date, bookings.status
                  FROM bookings
                  JOIN users ON bookings.user_id = users.id
                  JOIN cars ON bookings.car_id = cars.id";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    
    public function deleteBooking($id) {
        $query = "DELETE FROM bookings WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
    
    
    
    

}


