<?php
  // database details
  $host = 'localhost';
  $username = 'root';
  $password = '';
  $database = 'db_crud';

  // create a connection
  //$conn = new mysqli($host, $username, $password, $database);
  $con = mysqli_connect($host, $username, $password, $database);
?>