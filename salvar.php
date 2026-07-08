<?php
include("conexao.php");
//metúdo POSt enviar
$nome = $_POST["nome"];
$sobrenome = $_POST["sobrenome"];
$data = $_POST["data"];
$email = $_POST["email"];
$tel = $_POST["tel"];
$stmt =$conexao->prepare(
"INSERT INTO usuarios
(nome, sobrenome, data, email, tel)
VALUES (?, ?, ?, ?, ?)"
);
$stmt->bind_param(
و
Snome,
$sobrenome,
$data,
Semail,
Stel
);
if($stmt->execute()) {
echo "Dados cadastrados com sucesso!";
}else{
echo "Erro ao cadastrar.";
}
$stmt->close();
$conexao->close();
?>