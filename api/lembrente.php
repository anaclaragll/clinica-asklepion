<?php

header("Content-Type: application/json");

$dados = json_decode(file_get_contents("php://input"), true);

$id = $dados["id"];

$arquivo = "../dados/consultas.json";

$consultas = json_decode(
    file_get_contents($arquivo),
    true
);

foreach ($consultas as &$consulta) {

    if ($consulta["id"] == $id) {

        $consulta["reminderSent"] = true;
        $consulta["reminderSentAt"] = date("c");

    }

}

file_put_contents(
    $arquivo,
    json_encode($consultas, JSON_PRETTY_PRINT)
);

echo json_encode([
    "sucesso" => true
]);