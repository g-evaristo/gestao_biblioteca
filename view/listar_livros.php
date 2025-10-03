<?php
require_once "./../controller/controller_livro.php";

if(!isset($_SESSION['usuario'])){
    header("Location: login.php");
    exit();
}

$livro = new Livro();
if (isset($_POST['botao_pesquisar'])) {
    $resultados = $livro->filtrar_livro($_POST['pesquisar']);
} 
else {
    $resultados = $livro->listar_livros();
}
?>
<!DOCTYPE html>
<html lang="pt-br">
    <head>
        <meta charset="UTF-8">       
        <title>Lista de Livros</title>
        <style>
            table{
                border-collapse:collapse;
            }
            tr, td, th{
                padding: 12px;
            }
        </style>
    </head>
    <body>
        <h1>Lista de Livros</h1>
        <form method="POST">
            <input type="search" id="pesquisar" name="pesquisar" placeholder="Pesquisar...">
            <input type="submit" id="botao_pesquisar" name="botao_pesquisar" value="Filtrar">
        </form>
        
        <br>
        <table border="1">
            <tr>
                <th>ID</th>
                <th>Titulo</th>
                <th>Descrição</th>
                <th>Autor</th>
                <th>Editar</th>
                <th>Excluir</th>
            </tr>
            <?php
                if(count($resultados) > 0){
                    foreach($resultados as $r){
                        echo "<tr>";  
                        echo "<td>".$r["LIVRO_ID"]."</td>";
                        echo "<td>".$r["LIVRO_TITULO"]."</td>";
                        echo "<td>".$r["LIVRO_DESCRICAO"]."</td>";
                        echo "<td>".$r["LIVRO_AUTOR"]."</td>";
                        echo "<td><a href='editar_livro.php?acao=editar_livro&id=".$r["LIVRO_ID"]."'>Editar</a></td>";
                        echo "<td><a href='./../controller/controller_livro.php?acao=excluir_livro&id=".$r["LIVRO_ID"]."'>Excluir</a></td>";
                        echo "</tr>";                            
                    }
                }
                else{
                    echo "<tr>";  
                    echo "<th colspan='6'>Nenhum livro cadastrado!</th>";
                    echo "</tr>";       
                }
            ?>
        </table>
        <br>
        <a href="cadastro_livro.php"><button>Cadastrar Livro</button></a>
        <br>
        <br>
        <a href="inicial.php"><button>Voltar</button></a>
    </body>
</html>