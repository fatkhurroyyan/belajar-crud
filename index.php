<?php
include_once("config.php");

// Mengambil semua data pengguna dari database
$result = mysqli_query($con, "SELECT * FROM pengguna ORDER BY id DESC");
?>

<html>
<head>
    <title>Homepage</title>
    <style>
      table {
            width: 80%;
            border: 1px solid white;
            margin: auto;
        }
        table, th, td {
            border: 1px solid black;
            border-collapse: collapse;
            font-family: Poppins, sans-serif;
            background-color: #198754;
            color : white;
        }
        th, td {
            padding: 10px;
            text-align: left;
            text-align: center;
        }
        a {
            text-decoration: none;
            color: white;
            font-family: Poppins, sans-serif;
            background-color: #0d6efd;
            padding: 10px;
            border-radius: 5px;
        }
        a:hover {
            background-color: #054ada;
        }
        .header {
            margin-bottom: 20px;
            align-items: center;
            justify-content: center;
            text-align: center;
        }
    </style>
</head>

<body>
  <div>
    <div class="header">
      <h1 style="text-align: center; font-family: Poppins, sans-serif;">Aplikasi CRUD Sederhana dengan PHP dan MySQL</h1>
      <h2 style="text-align: center; font-family: Poppins, sans-serif;">Data Pengguna</h2>
      <a href="add.php">Tambah user</a>
    </div>
    
    <table>
      <tr>
        <th>Nama</th>
        <th>Email</th>
        <th>Password</th>
        <th>Update</th>
      </tr>
      <?php
      while($user_data = mysqli_fetch_array($result)) {
        echo "<tr>";
        echo "<td>".$user_data['name']."</td>";
        echo "<td>".$user_data['email']."</td>";
        echo "<td>".$user_data['password']."</td>";
        echo "<td><a href='edit.php?id=$user_data[id]'>Edit</a> | <a href='delete.php?id=$user_data[id]'>Delete</a></td></tr>";
      }
    ?>
    </table>
  </div>
  
</body>
</html>