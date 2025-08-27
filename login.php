<?php
include 'cabecalho.php';
$_SESSION['sessao Conectado '] = false; // Desconecta a sessão
$_SESSION['login'] = ""; // Limpa o login

if( isset($_COOKIE["loginCookie"]) ) {
   $loginCookie = $_COOKIE["loginCookie"];
} else {
   $loginCookie = "";
}

echo "<form name='formLogin' method='post'>
   <input type='text' name='login' value='$loginCookie'>
   <input type='password' name='senha'>
   <input type='submit' value='Login'>
</form>";

if($_POST){

    //login que veio do form
   $login = $_POST['login'];
   $senha = $_POST['senha'];
   setcookie("loginCookie", $login, time() + 86400); // Cria um cookie para o login
   // Aqui você pode adicionar a lógica de autenticação
   if ($login === 'admin' && $senha === 'password') {
       $_SESSION['sessao Conectado '] = true; // Define a sessão como conectada
       $_SESSION['login'] = $login; // Armazena o login na sessão
       header("Location: index.php"); // Redireciona para a página inicial
       exit();
   } else {
       echo "Login ou senha incorretos.";
   }
}