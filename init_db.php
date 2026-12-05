<?php
$db = new PDO('sqlite:' . __DIR__ . '/banco.db');
$db->exec("DROP TABLE IF EXISTS clientes");
$db->exec("CREATE TABLE clientes (id INTEGER PRIMARY KEY, identidad TEXT, nombre TEXT, cuenta TEXT)");
$db->exec("INSERT INTO clientes VALUES (1,'0801-0000-00001','Cliente Ficticio Uno','100-001'),
 (2,'0801-0000-00002','Cliente Ficticio Dos','100-002'),(3,'0801-0000-00003','Cliente Ficticio Tres','100-003')");
echo "Base de datos de prueba creada\n";
