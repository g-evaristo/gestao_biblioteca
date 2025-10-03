<?php
session_start();
if(!isset($_SESSION['usuario'])){
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="pt-br">
    <head>
        <meta charset="UTF-8">       
        <title>Página Inicial</title>
    </head>
    <body>
        <h1>Página Inicial</h1>
        <h2>Biblioteca Digital</h2>
        <h3>Bem vindo, <?php echo $_SESSION['usuario']['USU_NOME']; ?>!</h3>
        <a href="listar_livros.php"><button>Cadastrar Livro</button></a>
        <a href="gestao_acervo.php"><button>Gestão de Acervo</button></a>
        <a href="login.php"><button>Logout</button></a>
    </body>
</html>