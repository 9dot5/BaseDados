<?php

declare(strict_types=1);

$dsn = getenv('DB_DSN');
$username = getenv('DB_USER');
$password = getenv('DB_PASSWORD');

if ($dsn === false || trim($dsn) === '') {
	$host = getenv('DB_HOST');
	$port = getenv('DB_PORT');
	$database = getenv('DB_NAME');

	if (
		$host === false || trim($host) === '' ||
		$database === false || trim($database) === '' ||
		$username === false || trim($username) === ''
	) {
		error_log('Database configuration error: missing required environment variables (DB_HOST, DB_NAME, DB_USER, or DB_DSN).');
		http_response_code(500);
		exit('Database configuration error. Please contact the administrator.');
	}

	$portSegment = ($port !== false && trim($port) !== '') ? ';port=' . trim($port) : '';
	$dsn = sprintf('mysql:host=%s%s;dbname=%s;charset=utf8mb4', trim($host), $portSegment, trim($database));
}

$options = [
	PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
	PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
	PDO::ATTR_EMULATE_PREPARES => false,
];

try {
	$connection = new PDO(
		$dsn,
		$username !== false ? $username : null,
		$password !== false ? $password : null,
		$options
	);
} catch (PDOException $exception) {
	error_log('Database connection failed: ' . $exception->getMessage());
	http_response_code(500);
	exit('Unable to connect to the database.');
}