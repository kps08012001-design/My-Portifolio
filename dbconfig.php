<?php
session_start();

// Database အချက်အလက်များ
$servername = "localhost";
$username = "root";       
$password = "";             
$dbname = "portifolio_database"; // phpMyAdmin ထဲက နာမည်အမှန်
$port = 3308; // သင့်ရဲ့ MySQL Port

$message_status = "";

// Form ကနေ Data တွေ Submit လုပ်လာသလား စစ်ဆေးခြင်း
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Database သို့ ချိတ်ဆက်ခြင်း (Port 3308 ဖြင့်)
    $conn = new mysqli($servername, $username, $password, $dbname, $port);

    // ချိတ်ဆက်မှု အောင်မြင်/မအောင်မြင် စစ်ဆေးခြင်း
    if ($conn->connect_error) {
        die("Connection Failed: " . $conn->connect_error);
    }

    // SQL Injection ကာကွယ်ရန် Prepared Statement အသုံးပြုခြင်း
    $stmt = $conn->prepare("INSERT INTO contact_messages (full_name, email, message, phone) VALUES (?, ?, ?, ?)");
    
    // Form မှ Data များကို ယူခြင်း
    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $message = $_POST['message'];
    $phone = $_POST['phone'];
    
    // Parameter များ Bind လုပ်ခြင်း
    $stmt->bind_param("ssss", $full_name, $email, $message, $phone);

    // Query အလုပ်လုပ်ခြင်း ရှိ/မရှိ စစ်ဆေးပြီး Status သတ်မှတ်ခြင်း
    if ($stmt->execute()) {
        $message_status = "success";
    } else {
        $message_status = "error";
    }

    // ချိတ်ဆက်မှုများ ပြန်ပိတ်ခြင်း
    $stmt->close();
    $conn->close();
}
?>