<?php
require_once "../model/model_acervo.php";
session_start();

if (isset($_POST['botao_atualizar'])) {
    if($_POST['acao_acervo'] == "entrada"){
        $nova_qtd = $_POST['acervo_qtd'] + $_POST['qtd_aumentar_diminuir'];
    }
    if($_POST['acao_acervo'] == "saida"){
        $nova_qtd = $_POST['acervo_qtd'] - $_POST['qtd_aumentar_diminuir'];
        if($nova_qtd < 0){
            $nova_qtd = 0;
        }
        if($nova_qtd <= 5){
            echo "<script>
                alert('Estoque do livro está baixo!');
              </script>";
        }
    }
    $acervo = new Acervo();
    $success = $acervo->atualizar_acervo($nova_qtd, $_POST["livro_id"], $_SESSION['usuario']['USU_ID']);

    if($success){
        echo "<script>
                alert('Acervo atualizado com sucesso!');
                window.location.href = './../view/gestao_acervo.php';
              </script>";
    } 
    else {
        echo "<script>
                alert('Falha ao atualizar o acervo!');
                window.location.href = './../view/gestao_acervo.php';
              </script>";
    }
}
?>