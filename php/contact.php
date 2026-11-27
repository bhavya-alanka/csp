<?php

include "db.php";

$name=$_POST['name'];

$email=$_POST['email'];

$mobile=$_POST['mobile'];

$message=$_POST['message'];

$sql="INSERT INTO contact_messages
(name,email,mobile,message)

VALUES

('$name','$email','$mobile','$message')";

if(mysqli_query($conn,$sql)){

echo "<script>

alert('Message Sent Successfully');

window.location='../contact.html';

</script>";

}else{

echo "Error";

}

?>