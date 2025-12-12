<?php
include_once("config.php");

if(isset($_POST['update']))
{   
    $id = $_POST['id'];
    $name=$_POST['name'];
    $email=$_POST['email'];
    $password=$_POST['password'];
        
    $result = mysqli_query($con, "UPDATE pengguna SET name='$name',email='$email',password='$password' WHERE id=$id");
    
    header("Location: index.php");
    exit();
}
?>
<?php
$id = $_GET['id'];

$result = mysqli_query($con, "SELECT * FROM pengguna WHERE id=$id");

while($user_data = mysqli_fetch_array($result))
{
    $name = $user_data['name'];
    $email = $user_data['email'];
    $password = $user_data['password'];
}
?>
<html>
<head>  
    <title>Edit User Data</title>
    <style>
        table {
            width: 60%;
            border-collapse: collapse;
            margin-bottom: 20px;
            justify-content: center;
            align-items: center;
            background-color: #4CAF50;
            margin:auto;
            border-radius: 2rem;
            box-shadow: #000000ff 0px 10px 20px -10px;
        }
        td a {
            display: inline-block;
            margin: 0 10px;
            text-decoration: none;
            padding: 10px 15px;
            background-color: #2e70ffff;
            color: white;
            border-radius: 0.5rem;
            text-align: center;

        }
    </style>
</head>

<body>
    <a href="index.php">Home</a>
    
    <form name="update_user" method="post" action="edit.php">
        <table border="0">
            <tr> 
                <td>Name</td>
                <td><input type="text" name="name" value="<?php echo $name;?>"></td>
            </tr>
            <tr> 
                <td>Email</td>
                <td><input type="text" name="email" value="<?php echo $email;?>"></td>
            </tr>
            <tr> 
                <td>password</td>
                <td><input type="text" name="password" value="<?php echo $password;?>"></td>
            </tr>
            <tr>
                <td><input type="hidden" name="id" value="<?php echo $_GET['id'];?>"></td>
                <td><input type="submit" name="update" value="Update"></td>
            </tr>
        </table>
    </form>
</body>
</html>
