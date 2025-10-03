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
        <title>Gestão de Acervo</title>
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
        <h1>Gestão de Acervo</h1>
        <form method="POST">
            <input type="search" id="pesquisar" name="pesquisar" placeholder="Pesquisar...">
            <input type="submit" id="botao_pesquisar" name="botao_pesquisar" value="Filtrar">
        </form>
        
        <br>
        <table border="1">
            <tr>
                <th>ID</th>
                <th>Título</th>
                <th>Descrição</th>
                <th>Autor</th>
                <th>Quantidade no Acervo</th>
                <th>Ação</th>
                <th>Quantidade</th>
                <th>Atualizar Acervo</th>
            </tr>
            <?php
                if(count($resultados) > 0){
                    foreach($resultados as $r){
                        echo "<form method='POST' action='./../controller/controller_acervo.php'>";
                        echo "<tr>";  
                        echo "<td><input type='number' name='livro_id' id='livro_id' value='".$r["LIVRO_ID"]."' readonly></td>";
                        echo "<td>".$r["LIVRO_TITULO"]."</td>";
                        echo "<td>".$r["LIVRO_DESCRICAO"]."</td>";
                        echo "<td>".$r["LIVRO_AUTOR"]."</td>";
                        echo "<td><input type='number' name='acervo_qtd' id='acervo_qtd' value='".$r["ACERVO_QUANTIDADE"]."' readonly></td>";
                        echo "<td>
                                    <select id='acao_acervo' name='acao_acervo'>
                                        <option value=''>Selecione...</option>
                                        <option value='entrada'>Entrada no Acervo</option>
                                        <option value='saida'>Saída do Acervo</option>
                                    </select>
                                </td>";
                        echo " <td>
                                    <input type='number' id='qtd_aumentar_diminuir' name='qtd_aumentar_diminuir' min='0'>
                                </td>";
                        echo "<td><input type='submit' id='botao_atualizar' name='botao_atualizar' value='Atualizar Acervo'></td>";
                        echo "</tr>";    
                        echo "</form>";                        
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
        <br>
        <a href="inicial.php"><button>Voltar</button></a>
    </body>
</html>