<?php
require_once 'config/database.php';
$name='Daman'; $email='damanchoudhary2002@gmail.com'; $plain='admin123';
$stmt=$pdo->prepare('SELECT id FROM admins WHERE email=?'); $stmt->execute([$email]);
if($stmt->fetch()){ echo 'Admin already exists. Delete this file now.'; exit; }
$hash=password_hash($plain, PASSWORD_DEFAULT);
$ins=$pdo->prepare('INSERT INTO admins(name,email,password) VALUES(?,?,?)'); $ins->execute([$name,$email,$hash]);
echo 'Admin created successfully. Email: '.$email.' Password: '.$plain.'. Delete this file now.';
?>
