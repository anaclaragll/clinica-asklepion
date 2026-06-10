<?php

header("Content-Type: application/json");

$dados = json_decode(file_get_contents("php://input"), true);

$arquivo = "../dados/consultas.json";

$consultas = json_decode(file_get_contents($arquivo), true);

if (!$consultas) {
    $consultas = [];
}

$consulta = [
    "id" => uniqid(),
    "pacienteCpf" => $dados["pacienteCpf"],
    "pacienteNome" => $dados["pacienteNome"],
    "medicoId" => $dados["medicoId"],
    "medicoNome" => $dados["medicoNome"],
    "especialidade" => $dados["especialidade"],
    "day" => $dados["day"],
    "time" => $dados["time"],
    "createdAt" => date("c")
];

$consultas[] = $consulta;

file_put_contents(
    $arquivo,
    json_encode($consultas, JSON_PRETTY_PRINT)
);

echo json_encode([
    "sucesso" => true,
    "consulta" => $consulta
]);