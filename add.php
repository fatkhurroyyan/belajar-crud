<html>

<head>
    <title>Add Users</title>
</head>

<body>
    <a href="index.php">Go to Home</a>
    <br /><br />

    <form action="add.php" method="post" name="form1">
        <table width="25%" border="0">
            <tr>
                <td>Name</td>
                <td><input type="text" name="name"></td>
            </tr>
            <tr>
                <td>Email</td>
                <td><input type="text" name="email"></td>
            </tr>
            <tr>
                <td>Password</td>
                <td><input type="text" name="password"></td>
            </tr>
            <tr>
                <td></td>
                <td><input type="submit" name="submit" value="Add"></td>
            </tr>
        </table>
    </form>

    <?php

    if (isset($_POST['submit'])) {
        $name = $_POST['name'];
        $email = $_POST['email'];
        $password = $_POST['password'];

        // include database connection file
        include_once("config.php");

        // Insert user data into table
        $result = mysqli_query($con, "INSERT INTO pengguna(name ,email ,password) VALUES ('$name', '$email', '$password')");

        if (!$result) {
            echo "Error: " . mysqli_error($con);
        } else {
            echo "User added successfully. <a href='index.php'>View Users</a>";
        }
        ;
    }
    ?>
</body>

</html>
