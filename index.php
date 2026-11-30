<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<title>HealthCare Center</title>
</head>
<body>
	<h2>Check Patient by Name</h2>
	<hr>
	<form action="search.php" method="post">
		<label for="patient-name">Patient First Name:</label>
		<input type="text" id="patient-name" name="name" required>
		<input type="submit" name="submit_name" value="Search">
	</form>
</body>
</html>