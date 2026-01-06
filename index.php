<?php
session_start();

require_once 'config/database.php';

$db = new Database();
$conn = $db->getConnection();

if (!$conn) {
    die("Database connection failed!");
}

require_once 'views/header.php';


$page = $_GET['page'] ?? 'home'; //homepgae

switch ($page) {
    case 'register':
        include 'views/register.php';

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['register'])) {
            require_once 'controllers/UserController.php';
            $userController = new UserController();

            //data
            $full_name = $_POST['full_name'];
            $email = $_POST['email'];
            $password = $_POST['password'];

            //registration
            $message = $userController->register($full_name, $email, $password);

            //success or error 
            echo "<p>$message</p>";
        }
        break;
    case 'login':
        include 'views/login.php';

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
            require_once 'controllers/UserController.php';
            $userController = new UserController();

            $email = $_POST['email'];
            $password = $_POST['password'];

            //login
            $message = $userController->login($email, $password);

            echo "<p>$message</p>";

            if ($message === "Login successful!") {
                header("Location: index.php?page=profile");
                exit;
            }
        }
        break;
    case 'profile':
        if (!isset($_SESSION['user'])) {
            echo "<p>You must be logged in to view this page.</p>";
            exit;
        }

        include 'views/profile.php';
        break;
    case 'logout':
        session_start(); 
        session_destroy(); 
        header("Location: index.php?page=home"); 
        exit; 
        break;

    case 'home':
        include 'views/homepage.php';
        break;

    case 'car_details':
        include 'views/car_details.php';

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['book'])) {
            require_once 'controllers/BookingController.php';
            $bookingController = new BookingController();

            $startDate = $_POST['start_date'];
            $endDate = $_POST['end_date'];
            $userId = $_SESSION['user']['id'];
            $carId = $_GET['id'];

            $message = $bookingController->createBooking($userId, $carId, $startDate, $endDate);

            echo "<p>$message</p>";
        }
        break;

    case 'admin':
        include 'views/admin.php';
        break;

    case 'delete_car':
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
            echo "<p>Access denied.</p>";
            exit;
        }

        if (isset($_GET['id'])) {
            require_once 'controllers/CarController.php';
            $carController = new CarController();
            $carController->deleteCar($_GET['id']);
            header("Location: index.php?page=admin");
            exit;
        }
        break;

        case 'delete_booking':
            if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
                echo "<p>Access denied.</p>";
                exit;
            }
        
            if (isset($_GET['id'])) {
                require_once 'controllers/BookingController.php';
                $bookingController = new BookingController();
                if ($bookingController->deleteBooking($_GET['id'])) {
                    header("Location: index.php?page=admin");
                    exit;
                } else {
                    echo "<p>Failed to delete booking.</p>";
                }
            }
            break;
        

    case 'admin_add_car':
        include 'views/admin_add_edit_car.php';
        break;

    case 'edit_car':
        include 'views/admin_add_edit_car.php';
        break;


    case 'admin_save_car':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            require_once 'controllers/CarController.php';
            $carController = new CarController();

            $data = [
                'brand' => $_POST['brand'],
                'model' => $_POST['model'],
                'year' => $_POST['year'],
                'fuel_type' => $_POST['fuel_type'],
                'transmission' => $_POST['transmission'],
                'passengers' => $_POST['passengers'],
                'daily_price' => $_POST['daily_price'],
                'image_url' => $_POST['image_url']
            ];

            $id = isset($_POST['id']) ? intval($_POST['id']) : null;

            //update or add the car
            if ($carController->saveCar($data, $id)) {
                header("Location: index.php?page=admin");
                exit;
            } else {
                echo "<p>Failed to save car. Please try again.</p>";
            }
        }
        break;

    default:
        echo "<p>Welcome to iKarRental!</p>";
        break;


    
}

require_once 'views/footer.php';

