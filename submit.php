<?php
   $servername = "localhost";
   $username_db = "root"; // Default XAMPP MySQL username
   $password_db = "";     // Default XAMPP MySQL password (empty)
   $dbname = "user_db";   // Your database name

   // Create connection
   $conn = new mysqli($servername, $username_db, $password_db, $dbname);

   // Check connection
   if ($conn->connect_error) {
       die("Connection failed: " . $conn->connect_error);
   }

   if ($_SERVER["REQUEST_METHOD"] == "POST") {
       $fullname = $_POST['fullname'];
       $password = $_POST['password'];
       $email= $_POST['email'];
       $number = $_POST['number'];
       $select= $_POST['state'];
       

       // Hash the password for security
       #$hashed_password = password_hash($password, PASSWORD_DEFAULT);

       $sql = "INSERT INTO users (fullname, password,email,number,state) VALUES (?, ?,?,?,?)";
       $stmt = $conn->prepare($sql);
       $stmt->bind_param("sssis", $fullname, $password,$email, $number, $select,);

       if ($stmt->execute()) {
           echo "New record created successfully";
      echo "<p> <a href='login.html'>click here to login</a> </p>";
       } else {
           echo "Error: " . $sql . "<br>" . $conn->error;
       }

       $stmt->close();
   }
   $conn->close();
   ?>