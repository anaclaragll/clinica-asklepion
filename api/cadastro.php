<?php

header("Content-Type: application/json");

$dados = json_decode(file_get_contents("php://input"), true);

$nome = $dados["nome"];
$cpf = $dados["cpf"];
$senha = $dados["senha"];

$arquivo = "../dados/usuarios.json";

$usuarios = json_decode(file_get_contents($arquivo), true);

if (!$usuarios) {
    $usuarios = [];
}

$novoUsuario = [
    "id" => count($usuarios) + 1,
    "nome" => $nome,
    "cpf" => $cpf,
    "senha" => $senha,
    "tipo" => "paciente"
];

$usuarios[] = $novoUsuario;

file_put_contents(
    $arquivo,
    json_encode($usuarios, JSON_PRETTY_PRINT)
);

echo json_encode([
    "sucesso" => true,
    "mensagem" => "Usuário cadastrado!"
]);