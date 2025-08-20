<?php include 'db.php';
$name = $_POST['name'];
$email = $_POST['email'];
$dept = $_POST['dept'];
$salary=$_POST['salary'];
$join_date = $_POST['join_date'];

$sql="Insert into employees(name,email,dept,salary,join_date)VALUES ('$name','$email','$dept','$salary','$join_date')";

if($conn->query($sql)){
    echo"Employee added successfully! <a href='index.php'>Go Back</a>";
}
else{
    echo "Error: ".$conn->error;
}
?>


