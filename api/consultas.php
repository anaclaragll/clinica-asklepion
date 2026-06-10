<?php

header("Content-Type: application/json");

$arquivo = "../dados/consultas.json";

if (!file_exists($arquivo)) {
    echo json_encode([]);
    exit;
}

$consultas = json_decode(
    file_get_contents($arquivo),
    true
);

echo json_encode($consultas ?: []);