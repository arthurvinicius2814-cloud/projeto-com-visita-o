<?php 
session_start();

header('Content-Type: application/json');

$dbFile = 'data/achados.db';

function getDB() {
  global $dbFile;
  try {
    $db = new PDO('sqlite:' . $dbFile);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    return $db;
  } catch (PDOException $e) {
    die(json_encode(['error' => 'DB error: ' . $e->getMessage()]));
  }
}

function initDB() {
  global $dbFile;
  $db = getDB();
  $db->exec("CREATE TABLE IF NOT EXISTS users (
    id INTEGER PRIMARY KEY,
    username TEXT UNIQUE,
    password TEXT,
    created_at TEXT
  )");
  
  $db->exec("CREATE TABLE IF NOT EXISTS items (
    id TEXT PRIMARY KEY,
    title TEXT,
    description TEXT,
    location TEXT,
    contact TEXT,
    type TEXT,
    photo TEXT,
    date TEXT,
    resolved INTEGER DEFAULT 0,
    user_id INTEGER
  )");

  $db->exec("CREATE TABLE IF NOT EXISTS visits (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    ip TEXT,
    user_agent TEXT,
    page TEXT,
    referrer TEXT,
    username TEXT,
    visited_at TEXT
  )");
  
  $count = $db->query("SELECT COUNT(*) FROM users WHERE username='admin'")->fetchColumn();
  if (!$count) {
    $stmt = $db->prepare("INSERT INTO users (username, password, created_at) VALUES (?, ?, ?)");
    $stmt->execute(['admin', password_hash('123456', PASSWORD_DEFAULT), date('c')]);
  }
}

initDB();

function requireLogin() {
  if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    http_response_code(401);
    echo json_encode(['error' => 'Login required']);
    exit;
  }
}

$action = $_GET['action'] ?? '';

switch ($action) {
  case 'register':
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      $db = getDB();
      $username = trim($_POST['username'] ?? '');
      $password = $_POST['password'] ?? '';
      
      if (strlen($username) < 3) {
        http_response_code(400);
        echo json_encode(['error' => 'Usuário precisa ter pelo menos 3 caracteres']);
        break;
      }
      if (strlen($password) < 4) {
        http_response_code(400);
        echo json_encode(['error' => 'Senha precisa ter pelo menos 4 caracteres']);
        break;
      }
      
      $check = $db->prepare("SELECT COUNT(*) FROM users WHERE username = ?");
      $check->execute([$username]);
      if ($check->fetchColumn() > 0) {
        http_response_code(409);
        echo json_encode(['error' => 'Este usuário já existe']);
        break;
      }
      
      $stmt = $db->prepare("INSERT INTO users (username, password, created_at) VALUES (?, ?, ?)");
      $stmt->execute([$username, password_hash($password, PASSWORD_DEFAULT), date('c')]);
      echo json_encode(['success' => true, 'message' => 'Conta criada com sucesso!']);
    }
    break;

  case 'login':
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      $db = getDB();
      $stmt = $db->prepare("SELECT * FROM users WHERE username = ?");
      $stmt->execute([$_POST['username']]);
      $user = $stmt->fetch(PDO::FETCH_ASSOC);
      
      if ($user && password_verify($_POST['password'], $user['password'])) {
        $_SESSION['logged_in'] = true;
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        echo json_encode(['success' => true, 'username' => $user['username']]);
      } else {
        http_response_code(401);
        echo json_encode(['success' => false, 'error' => 'Credenciais inválidas']);
      }
    }
    break;

  case 'check':
    if (isset($_SESSION['logged_in']) && $_SESSION['logged_in']) {
      echo json_encode(['logged_in' => true, 'username' => $_SESSION['username'] ?? '']);
    } else {
      echo json_encode(['logged_in' => false]);
    }
    break;

  case 'logout':
    session_destroy();
    echo json_encode(['success' => true]);
    break;

  case 'list':
    requireLogin();
    $db = getDB();
    $stmt = $db->query("SELECT * FROM items ORDER BY date DESC");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
    break;

  case 'create':
    requireLogin();
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      $db = getDB();
      
      $stmt = $db->prepare("INSERT INTO items (id, title, description, location, contact, type, date, user_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
      $id = uniqid();
      $stmt->execute([
        $id, 
        $_POST['title'], 
        $_POST['description'], 
        $_POST['location'], 
        $_POST['contact'], 
        $_POST['type'], 
        date('c'),
        $_SESSION['user_id'] ?? null
      ]);
      
      if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = 'data/uploads/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
        $fileName = $id . '.' . pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
        $filePath = $uploadDir . $fileName;
        if (move_uploaded_file($_FILES['photo']['tmp_name'], $filePath)) {
          $photoStmt = $db->prepare("UPDATE items SET photo = ? WHERE id = ?");
          $photoStmt->execute([$filePath, $id]);
        }
      }
      
      echo json_encode(['success' => true, 'id' => $id]);
    }
    break;

  case 'toggle':
    requireLogin();
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      $db = getDB();
      $stmt = $db->prepare("UPDATE items SET resolved = CASE WHEN resolved = 1 THEN 0 ELSE 1 END WHERE id = ?");
      $stmt->execute([$_POST['id']]);
      echo json_encode(['success' => true]);
    }
    break;

  case 'delete':
    requireLogin();
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      $db = getDB();
      $stmt = $db->prepare("DELETE FROM items WHERE id = ?");
      $stmt->execute([$_POST['id']]);
      echo json_encode(['success' => true]);
    }
    break;

  case 'track_visit':
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      $db = getDB();
      $ip = $_SERVER['REMOTE_ADDR'] ?? '';
      // Anonimiza parcialmente o IP (ex: 192.168.x.x)
      $ipParts = explode('.', $ip);
      if (count($ipParts) === 4) {
        $ip = $ipParts[0] . '.' . $ipParts[1] . '.x.x';
      }
      $stmt = $db->prepare("INSERT INTO visits (ip, user_agent, page, referrer, username, visited_at) VALUES (?, ?, ?, ?, ?, ?)");
      $stmt->execute([
        $ip,
        substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 255),
        $_POST['page'] ?? '',
        $_POST['referrer'] ?? '',
        $_POST['username'] ?? '',
        date('c')
      ]);
      echo json_encode(['success' => true]);
    }
    break;

  case 'list_visits':
    requireLogin();
    $db = getDB();
    $limit = min(intval($_GET['limit'] ?? 100), 500);
    $stmt = $db->prepare("SELECT * FROM visits ORDER BY visited_at DESC LIMIT ?");
    $stmt->execute([$limit]);
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
    break;

  case 'visit_stats':
    requireLogin();
    $db = getDB();
    $total = $db->query("SELECT COUNT(*) FROM visits")->fetchColumn();
    $today = $db->query("SELECT COUNT(*) FROM visits WHERE date(visited_at) = date('now')")->fetchColumn();
    $unique = $db->query("SELECT COUNT(DISTINCT ip) FROM visits")->fetchColumn();
    echo json_encode(['total' => $total, 'today' => $today, 'unique_ips' => $unique]);
    break;

  default:
    http_response_code(400);
    echo json_encode(['error' => 'Ação inválida']);
}
?>
