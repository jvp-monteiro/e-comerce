<?php
session_start(); // Inicia a sessão PHP, permitindo usar variáveis de sessão

// Verifica se existe uma variável de sessão chamada 'sessao Conectado '
if (isset($_SESSION['sessao Conectado '])) {
    // Se existir, armazena o valor dessa variável em $sessaoConectado
    $sessaoConectado = $_SESSION['sessao Conectado '];
    // Também armazena o valor da variável de sessão 'login' em $login
    $login = $_SESSION['login'];
}

else {
    $sessaoConectado = false;
   
}
if ($sessaoConectado) {
    $idSessao = session_id(); // Obtém o ID da sessão atual
    echo "<br> <a href='logout.php'>Sair</a>
        <br>Ola, $login (id sessao:<b>$idSessao</b>)<br>
        <a href='produtos.php'>Produtos</a>
        <a href='usuarios.php'>Usuários</a>
    ";
}
    else {
    echo "<a href='login.php'>Login</a>";
    }
echo "<hr>";
?>