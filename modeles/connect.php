
<?php
// Connexion et fonctions modèles

// Chargement des variables d'environnement depuis prive/danger/.env
$envPath = __DIR__ . '/../prive/danger/.env';
if (file_exists($envPath)) {
	$lines = file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
	foreach ($lines as $line) {
		if (strpos(trim($line), '#') === 0) continue;
		list($key, $value) = array_map('trim', explode('=', $line, 2));
		$_ENV[$key] = $value;
	}
}

$host = $_ENV['DB_HOST'] ?? 'localhost';
$db = $_ENV['DB_NAME'] ?? '';
$user = $_ENV['DB_USER'] ?? '';
$pass = $_ENV['DB_PASS'] ?? '';
$charset = $_ENV['DB_CHARSET'] ?? 'utf8mb4';

// Construction du DSN (Data Source Name)
$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
	PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Gestion des erreurs
	PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Résultat en tableau associatif
	PDO::ATTR_EMULATE_PREPARES   => false,                  // Désactive l'émulation
];

try {
	$pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
	die("Erreur de connexion : " . $e->getMessage());
}

// Fonctions centralisées pour les requêtes SQL

// --- VOITURES ---
function getAllVoitures() {
	global $pdo;
	$stmt = $pdo->query("SELECT * FROM t_voiture");
	return $stmt->fetchAll();
}

function getVoitureById($id) {
	global $pdo;
	$stmt = $pdo->prepare("SELECT * FROM t_voiture WHERE id_voiture = ?");
	$stmt->execute([$id]);
	return $stmt->fetch();
}

function getLastVoitures($limit = 3) {
	global $pdo;
	$stmt = $pdo->prepare("SELECT * FROM t_voiture ORDER BY id_voiture DESC LIMIT ?");
	$stmt->bindValue(1, (int)$limit, PDO::PARAM_INT);
	$stmt->execute();
	return $stmt->fetchAll();
}

// --- CONSTRUCTEURS ---
function getAllConstructeurs() {
	global $pdo;
	$stmt = $pdo->query("SELECT * FROM t_construct");
	return $stmt->fetchAll();
}

function getConstructeurById($id) {
	global $pdo;
	$stmt = $pdo->prepare("SELECT * FROM t_construct WHERE id_construct = ?");
	$stmt->execute([$id]);
	return $stmt->fetch();
}

// Ajoute ici d'autres fonctions selon tes besoins (ajout, suppression, update...)
