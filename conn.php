<?php
$conn=mysqli_connect("localhost","root","","legends");
if ($conn) {
    echo "your connected";
}
else {
    echo "your not connected successfully";
}
?>