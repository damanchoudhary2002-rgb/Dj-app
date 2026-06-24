<?php
require_once 'config/database.php';
require_once 'includes/functions.php';
if($_SERVER['REQUEST_METHOD']!=='POST'){ header('Location: index.php'); exit; }
$name=trim($_POST['name']??''); $email=trim($_POST['email']??''); $phone=trim($_POST['phone']??''); $event_type=trim($_POST['event_type']??''); $event_date=trim($_POST['event_date']??''); $message=trim($_POST['message']??'');
$stmt=$pdo->prepare('INSERT INTO bookings(name,email,phone,event_type,event_date,message,status) VALUES(?,?,?,?,?,?,?)'); $stmt->execute([$name,$email,$phone,$event_type,$event_date,$message,'new']);
$stmt=$pdo->prepare('INSERT INTO contacts(name,email,phone,subject,message,status) VALUES(?,?,?,?,?,?)'); $stmt->execute([$name,$email,$phone,$event_type,$message,'new']);
?>
<!DOCTYPE html><html><head><title>Booking Submitted</title><link rel="stylesheet" href="assets/css/style.css"></head><body><section class="section"><div class="container"><div class="booking-card" style="max-width:620px;margin:60px auto;text-align:center"><h2>Thank you!</h2><p>Your enquiry has been submitted successfully. We will contact you soon.</p><a href="index.php" class="btn btn-primary">Back to Home</a></div></div></section></body></html>
