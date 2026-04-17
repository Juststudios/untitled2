<?php
$username = $_POST['username'];
$password = $_POST['password'];
include 'connect.php';
$query = "SELECT * FROM users, Where username= $username";
$result = mysqli_query($conn, $query);

if($countrow>0){
    //I have found something
    while($row = mysqli_fetch_assoc($result)){


}
}


echo "hey $row";
echo "hey $username";
echo "hey $password";
echo htmlspecialchars($_SERVER["PHP_SELF"]);
?>