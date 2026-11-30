<?php

declare(strict_types=1);

$rawName = $_POST['name'] ?? $_GET['name'] ?? '';
$byname = is_string($rawName) ? trim($rawName) : '';

$patients = [];
$errorMessage = null;

if ($byname === '') {
	http_response_code(400);
	$errorMessage = 'Please provide a patient name to search.';
} else {
	require_once __DIR__ . '/connection.php';

	$escapedPrefix = str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $byname) . '%';

	try {
		$statement = $connection->prepare("SELECT name FROM patient WHERE name LIKE :prefix ESCAPE '!' ORDER BY name ASC");
		$statement->execute([':prefix' => $escapedPrefix]);
		$patients = $statement->fetchAll();
	} catch (PDOException $exception) {
		error_log('Patient search query failed: ' . $exception->getMessage());
		http_response_code(500);
		$errorMessage = 'An error occurred while searching for patients.';
	}
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<title>HealthCare Center</title>
</head>
<body>
	<h2>Choose the Patient</h2>
	<hr>
	<?php if ($errorMessage !== null): ?>
		<p><?php echo htmlspecialchars($errorMessage, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></p>
	<?php elseif (count($patients) === 0): ?>
		<p>No patients found matching "<?php echo htmlspecialchars($byname, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>".</p>
	<?php else: ?>
		<form>
			<label for="patient">Patient:</label>
			<select id="patient" name="patient">
				<?php foreach ($patients as $row): ?>
					<?php $menuName = htmlspecialchars((string) $row['name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
					<option value="<?php echo $menuName; ?>"><?php echo $menuName; ?></option>
				<?php endforeach; ?>
			</select>
		</form>
	<?php endif; ?>
	<p><a href="index.php">Back to search</a></p>
</body>
</html>