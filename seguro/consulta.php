<?php
declare(strict_types=1);

session_set_cookie_params(['httponly' => true, 'samesite' => 'Strict',
    'secure' => !empty($_SERVER['HTTPS'])]);
session_start();
header("Content-Security-Policy: default-src 'self'; frame-ancestors 'none'");
header('X-Content-Type-Options: nosniff');

$_SESSION['csrf'] ??= bin2hex(random_bytes(32));

function e(string $v): string {
    return htmlspecialchars($v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

$filas = [];
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf'] ?? '';
    $identidad = $_POST['identidad'] ?? '';
    if (!is_string($token) || !hash_equals($_SESSION['csrf'], $token)) {
        http_response_code(403);
        exit('Solicitud rechazada: token CSRF invalido');
    }
    if (!is_string($identidad) || !preg_match('/^\d{4}-\d{4}-\d{5}$/D', $identidad)) {
        http_response_code(400);
        $error = 'Formato de identidad invalido';
    } else {
        try {
            $db = new PDO('sqlite:' . __DIR__ . '/../banco.db', null, null, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
            $st = $db->prepare('SELECT nombre, cuenta FROM clientes WHERE identidad = :identidad');
            $st->execute([':identidad' => $identidad]);
            $filas = $st->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $ex) {
            error_log($ex->getMessage());
            http_response_code(500);
            $error = 'Error interno';
        }
    }
}
?>
<!doctype html>
<meta charset="utf-8"><title>Consulta de clientes</title>
<form method="post">
  <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
  <input name="identidad" maxlength="15" placeholder="0000-0000-00000" required>
  <button>Consultar</button>
</form>
<p><?= e($error) ?></p>
<?php foreach ($filas as $f): ?>
  <p><?= e($f['nombre']) ?> - <?= e($f['cuenta']) ?></p>
<?php endforeach; ?>
