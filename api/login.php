<?php

session_start();

header("Content-Type: application/json");

$dados = json_decode(file_get_contents("php://input"), true);

$cpf = $dados["cpf"];
$senha = $dados["senha"];

$usuarios = json_decode(
    file_get_contents("../dados/usuarios.json"),
    true
);

foreach ($usuarios as $usuario) {

    if (
    $usuario["cpf"] == $cpf &&
    $usuario["senha"] == $senha &&
    $tipo = $dados["tipo"];
   $senha = $dados["senha"];
) {

        $_SESSION["usuario"] = $usuario;

        echo json_encode([
            "sucesso" => true,
            "usuario" => $usuario
        ]);

        exit;
    }
}

echo json_encode([
    "sucesso" => false,
    "mensagem" => "CPF ou senha inválidos"
]);