<?php
include 'cabecalho.php';
session_destroy(); // Destroi a sessão
setcookie("PHPSESSID", "", time() - 3600, "/"); // Remove o cookie da sessão

session_start();
session_regenerate_id(); // Regenera o ID da sessão

header("Location: index.php"); // Redireciona para a página inicial
exit();

?>