<?php

// Database connection
    $host = "localhost";
    $username = "root";
    $password = "";
    $database = "exp_gilgit";
    $error = '';

    $connection = new mysqli($host, $username, $password, $database);

    if($connection) {
      if($_POST){
        $email = $_POST['email'];
        $password = $_POST['password'];

        // $sql = 'SELECT * FROM admins';
        $sql = "SELECT name, email, password FROM admins WHERE email='$email' AND password='$password'";

        $result = $connection->query($sql);

        if($result && $result->num_rows > 0) {
           while($row = $result->fetch_assoc()) {
            echo " email: " . $row["email"]. " password:  " . $row["password"]. "<br>";
            if($row["email"] == $email && $row["password"] == $password) {
               header("Location: dashboard.php?fullname=" . urlencode($row["email"]));
               exit;
            } else {
              $error = "Invalid credentials";
            }
          }
        } else {
          $error = "Invalid credentials";
        }
      }
    }

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
      <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap"
        rel="stylesheet">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="../css/admin.css">
</head>

<body class="bg-light">
  
    
<div class="login-form container">
  <form method="POST">
    <h3>Login Form</h3>
    <div class="mb-3">
      <label for="exampleInputEmail1" class="form-label">Email address</label>
      <input type="email" class="form-control" name="email" required="required" id="exampleInputEmail1" aria-describedby="emailHelp">
      <div id="emailHelp" class="form-text">We'll never share your email with anyone else.</div>
    </div>
    <div class="mb-3">
      <label for="exampleInputPassword1" class="form-label">Password</label>
      <input type="password" required="required" name="password" class="form-control" id="exampleInputPassword1">
    </div>
    <p class="text-red"><?php echo $error; ?></p>
    <button type="submit" class="btn btn-primary">Login</button>
  </form>
</div>
</body>

</html>