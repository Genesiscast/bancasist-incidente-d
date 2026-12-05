<?php
// VERSION VULNERABLE - solo para laboratorio local
$db = new PDO('sqlite:' . __DIR__ . '/../banco.db');
$identidad = $_GET['identidad'] ?? '';
$sql = "SELECT nombre, cuenta FROM clientes WHERE identidad = '" . $identidad . "'";
foreach ($db->query($sql) as $f) {
    echo "<p>" . $f['nombre'] . " - " . $f['cuenta'] . "</p>";
}
echo "<p>Busqueda: " . $identidad . "</p>";
