<?php

$conn = mysqli_connect('localhost', 'root', '', 'smartlink');

$email = 'admin@gmail.com';
$password = password_hash('admin123', PASSWORD_ARGON2ID);
$username = 'Admin';

mysqli_query($conn, "INSERT INTO admin(email,password,username) VALUES('$email', '$password', '$username')");