<?php

include "db.php";

$name=$_POST['name'];

$age=$_POST['age'];

$gender=$_POST['gender'];

$mobile=$_POST['mobile'];

$address=$_POST['address'];

$department=$_POST['department'];

$doctor=$_POST['doctor'];

$date=$_POST['date'];

$time=$_POST['time'];

$sql="INSERT INTO appointments
(name,age,gender,mobile,address,department,doctor,appointment_date,appointment_time)

VALUES

('$name','$age','$gender','$mobile','$address','$department','$doctor','$date','$time')";

if(mysqli_query($conn,$sql)){

echo "<script>

alert('Appointment Booked Successfully');

window.location='../appointment.html';

</script>";

}else{

echo "Error";

}

?>