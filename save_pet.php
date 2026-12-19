<?php
session_start();

// Check if seller is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'seller') {
    header("Location: login.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "lovpet_db");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$seller_id = $_SESSION['user_id'];

// Get form data
$name = $_POST['petName'];
$category = $_POST['category'];
$breed = $_POST['breed'];
$gender = $_POST['gender'];
$age = intval($_POST['age']);
$color = $_POST['color'];
$address = $_POST['address'];
$contact = $_POST['number'];
$vaccinated = $_POST['vaccinated'];
$price = floatval($_POST['price']);
$description = $_POST['description'];

// Handle multiple image uploads
$target_dir = "uploads/";
if (!file_exists($target_dir)) {
    mkdir($target_dir, 0777, true);
}

$uploaded_images = [];
$allowed_types = ['jpg', 'jpeg', 'png', 'gif'];

// Loop through each uploaded file
foreach ($_FILES['images']['tmp_name'] as $key => $tmp_name) {
    if ($_FILES['images']['error'][$key] === UPLOAD_ERR_OK) {
        $file_name = $_FILES['images']['name'][$key];
        $file_tmp = $_FILES['images']['tmp_name'][$key];
        
        // Get file extension
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        
        // Validate file type
        if (!in_array($file_ext, $allowed_types)) {
            die("Error: Invalid file type for file $file_name. Only JPG, JPEG, PNG & GIF allowed.");
        }
        
        // Validate image
        $check = getimagesize($file_tmp);
        if ($check === false) {
            die("Error: File $file_name is not a valid image.");
        }
        
        // Generate unique filename
        $new_file_name = time() . '_' . uniqid() . '.' . $file_ext;
        $target_file = $target_dir . $new_file_name;
        
        // Upload file
        if (move_uploaded_file($file_tmp, $target_file)) {
            $uploaded_images[] = $target_file;
        } else {
            die("Error uploading file $file_name.");
        }
    } else {
        die("Error uploading file. Please try again.");
    }
}

if (empty($uploaded_images)) {
    die("No images uploaded.");
}

// First image is main image
$main_image = $uploaded_images[0];
// Store all images as comma-separated string
$all_images = implode(',', $uploaded_images);

// Insert into database
$sql = "INSERT INTO pets (seller_id, name, category, breed, gender, age, color, vaccinated, address, contact, price, description, image, images) 
        VALUES ('$seller_id', '$name', '$category', '$breed', '$gender', '$age', '$color', '$vaccinated', '$address', '$contact', '$price', '$description', '$main_image', '$all_images')";

if ($conn->query($sql) === TRUE) {
    $_SESSION['flash'] = 'Pet listing published.';
    header("Location: seller_dashboard.php?success=1");
    exit();
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>