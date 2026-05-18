<?php
// Activation du rapport d'erreurs pour le débogage
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

header("Content-Type: application/json; charset=UTF-8");

// Configuration de la base de données
$host = 'localhost';
$db   = 'bibliomanager';
$user = 'root';
$pass = ''; // Mets ton mot de passe ici si tu en as un (ex: sous Ubuntu)
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    echo json_encode(["error" => "Erreur de connexion à la base de données : " . $e->getMessage()]);
    exit;
}

$action = $_GET['action'] ?? '';

switch($action) {
    case 'list':
        $stmt = $pdo->query("SELECT id, titre, auteur, genre, annee, isbn, pages, statut, langue, description as `desc`, date_ajout as d FROM livres ORDER BY id DESC");
        echo json_encode($stmt->fetchAll());
        break;

    case 'save':
        $data = json_decode(file_get_contents('php://input'), true);
        if (!$data || empty($data['titre']) || empty($data['auteur'])) {
            echo json_encode(["success" => false, "message" => "Données incomplètes."]);
            break;
        }

        if (!empty($data['id'])) {
            // Modification
            $sql = "UPDATE livres SET titre = :titre, auteur = :auteur, genre = :genre, annee = :annee, isbn = :isbn, pages = :pages, statut = :statut, langue = :langue, description = :desc WHERE id = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                'titre' => $data['titre'],
                'auteur' => $data['auteur'],
                'genre' => $data['genre'],
                'annee' => $data['annee'],
                'isbn' => $data['isbn'],
                'pages' => $data['pages'],
                'statut' => $data['statut'],
                'langue' => $data['langue'],
                'desc' => $data['desc'],
                'id' => $data['id']
            ]);
        } else {
            // Insertion d'un nouveau livre
            $sql = "INSERT INTO livres (titre, auteur, genre, annee, isbn, pages, statut, langue, description, date_ajout) VALUES (:titre, :auteur, :genre, :annee, :isbn, :pages, :statut, :langue, :desc, CURDATE())";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                'titre' => $data['titre'],
                'auteur' => $data['auteur'],
                'genre' => $data['genre'],
                'annee' => $data['annee'],
                'isbn' => $data['isbn'],
                'pages' => $data['pages'],
                'statut' => $data['statut'],
                'langue' => $data['langue'],
                'desc' => $data['desc']
            ]);
        }
        echo json_encode(["success" => true]);
        break;

    case 'delete':
        $id = intval($_GET['id'] ?? 0);
        $stmt = $pdo->prepare("DELETE FROM livres WHERE id = ?");
        $stmt->execute([$id]);
        echo json_encode(["success" => true]);
        break;

    case 'bulk_delete':
        $data = json_decode(file_get_contents('php://input'), true);
        if (!empty($data['ids']) && is_array($data['ids'])) {
            $in = str_repeat('?,', count($data['ids']) - 1) . '?';
            $stmt = $pdo->prepare("DELETE FROM livres WHERE id IN ($in)");
            $stmt->execute($data['ids']);
            echo json_encode(["success" => true]);
        } else {
            echo json_encode(["success" => false]);
        }
        break;

    case 'toggle_status':
        $id = intval($_GET['id'] ?? 0);
        $stmt = $pdo->prepare("SELECT statut FROM livres WHERE id = ?");
        $stmt->execute([$id]);
        $livre = $stmt->fetch();
        
        if ($livre) {
            $newStatus = $livre['statut'];
            if ($livre['statut'] === 'disponible') $newStatus = 'emprunte';
            elseif ($livre['statut'] === 'emprunte') $newStatus = 'disponible';
            
            $update = $pdo->prepare("UPDATE livres SET statut = ? WHERE id = ?");
            $update->execute([$newStatus, $id]);
            echo json_encode(["success" => true, "newStatus" => $newStatus]);
        } else {
            echo json_encode(["success" => false]);
        }
        break;

    default:
        echo json_encode(["error" => "Action non spécifiée ou incorrecte."]);
        break;
}
?>