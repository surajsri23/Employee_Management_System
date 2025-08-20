<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Employee</title>
</head>
<body>
    <h2>Add Employee</h2>
    <form action="insert.php" method="post">
     Name: <input type="text" name="name" required><br>
     Email: <input type="email" name="email" required><br>
     Department: <input type="text" name="dept"><br>  
     Salary: <input type="number" name="salary" step="0.01"><br>
     Join Date: <input type="date" name="join_date"><br>
     <input type="submit" value="Add Employee">
    </form>
</body>
</html>