<?php
require_once 'config/database.php';

class CarController
{
    private $conn;

    public function __construct()
    {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    public function getAvailableCars()
    {
        $query = "SELECT * FROM cars WHERE availability = 'Available'";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getCarById($id)
    {
        $query = "SELECT * FROM cars WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getAllCars()
    {
        $query = "SELECT * FROM cars";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function deleteCar($id)
    {
        $query = "DELETE FROM cars WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }

    public function saveCar($data, $id = null)
    {
        if ($id) {
            // Update existing car
            $query = "UPDATE cars SET brand = :brand, model = :model, year = :year, fuel_type = :fuel_type,
                      transmission = :transmission, passengers = :passengers, daily_price = :daily_price,
                      image_url = :image_url WHERE id = :id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $id); 
        } else {
            // new car
            $query = "INSERT INTO cars (brand, model, year, fuel_type, transmission, passengers, daily_price, image_url, availability, created_at)
                      VALUES (:brand, :model, :year, :fuel_type, :transmission, :passengers, :daily_price, :image_url, 'Available', NOW())";
            $stmt = $this->conn->prepare($query);
        }

        $stmt->bindParam(':brand', $data['brand']);
        $stmt->bindParam(':model', $data['model']);
        $stmt->bindParam(':year', $data['year']);
        $stmt->bindParam(':fuel_type', $data['fuel_type']);
        $stmt->bindParam(':transmission', $data['transmission']);
        $stmt->bindParam(':passengers', $data['passengers']);
        $stmt->bindParam(':daily_price', $data['daily_price']);
        $stmt->bindParam(':image_url', $data['image_url']);

        return $stmt->execute();
    }

    public function getFilteredCars($filters) {
        $query = "SELECT * FROM cars WHERE availability = 'Available'";
        $params = [];
    
        if (!empty($filters['availability_start']) && !empty($filters['availability_end'])) {
            $query .= " AND id NOT IN (
                SELECT car_id FROM bookings 
                WHERE NOT (:availability_end < start_date OR :availability_start > end_date)
            )";
            $params[':availability_start'] = $filters['availability_start'];
            $params[':availability_end'] = $filters['availability_end'];
        }
    
        if (!empty($filters['transmission'])) {
            $query .= " AND transmission = :transmission";
            $params[':transmission'] = $filters['transmission'];
        }
    
        if (!empty($filters['passengers'])) {
            $query .= " AND passengers >= :passengers";
            $params[':passengers'] = $filters['passengers'];
        }
    
        if (!empty($filters['price_min'])) {
            $query .= " AND daily_price >= :price_min";
            $params[':price_min'] = $filters['price_min'];
        }
    
        if (!empty($filters['price_max'])) {
            $query .= " AND daily_price <= :price_max";
            $params[':price_max'] = $filters['price_max'];
        }
    
        $stmt = $this->conn->prepare($query);
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    


}
