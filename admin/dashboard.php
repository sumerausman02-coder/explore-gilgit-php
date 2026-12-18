<?php

// Database connection
    $host = "localhost";
    $username = "root";
    $password = "";
    $database = "exp_gilgit";

     $connection = new mysqli($host, $username, $password, $database);

    if($connection) {
         $sql = 'SELECT * FROM contact';
          $result = $connection->query($sql);
    }

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
     <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap"
        rel="stylesheet">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="../css/admin.css">
</head>
<body>
    <div class="container">
        <h3 class="mt-5">Inquiries</h3>
        <a href="index.php">logout</a>
        <table class="table">
            <thead>
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">Fullname</th>
                    <th scope="col">Email</th>
                    <th scope="col">Phone</th>
                    <th scope="col">Travel Date</th>
                    <th scope="col">Place of Interest</th>
                    <th scope="col">Group Size</th>
                    <th scope="col">Message</th>
                </tr>
            </thead>

            
            <tbody>
                 <?php
                $count = 1;

                if ($result && $result->num_rows > 0) {

                    while ($row = $result->fetch_assoc()) {
             ?>
                <tr>
                    <th scope="row"><?php echo $row['id']; ?></th>
                    <td><?php echo $row['fullname']; ?></td>
                    <td><?php echo $row['email']; ?></td>
                    <td><?php echo $row['phone']; ?></td>
                    <td><?php echo $row['travel_date']; ?></td>
                    <td><?php echo $row['place_of_interest']; ?></td>
                    <td><?php echo $row['group_size']; ?></td>
                    <td><?php echo $row['message']; ?></td>
                </tr>
            <?php
                    }
                }
             
            ?>
                
            </tbody>
            </table>
    </div>
</body>
</html>