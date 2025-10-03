<?php
require_once "./../controller/controller_livro.php";

if(!isset($_SESSION['usuario'])){
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="pt-br">
    <head>
        <meta charset="UTF-8">       
        <title>Editar Livro</title>
    </head>
    <body>
        <h1>Editar Livro</h1>
        <form action="" method="POST">
            <label>Titulo:</label>
            <br>
            <input type="text" id="titulo" name="titulo" value="<?php echo $livro_editar["LIVRO_TITULO"]; ?>" required>

            <br>
            <br>

            <label>Descrição:</label>
            <br>
            <input type="text" id="descricao" name="descricao" value="<?php echo $livro_editar["LIVRO_DESCRICAO"]; ?>" required>

            <br>
            <br>

            <label>Autor:</label>
            <br>
            <input type="text" id="autor" name="autor" value="<?php echo $livro_editar["LIVRO_AUTOR"]; ?>" required>

            <br>
            <br>

            <input type="submit" id="editar_livro" name="editar_livro" value="Salvar Alterações">
        </form>
        <br>
        <a href="inicial.php"><button>Voltar</button></a>
    </body>
</html>