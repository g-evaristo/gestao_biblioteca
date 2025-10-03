<?php
    require_once "../model/model_livro.php";
    session_start();

    //CADASTRAR LIVRO
    if(isset($_POST["cadastrar_livro"])){
        $livro = new Livro();
        $resultado = $livro->cadastrar_livro($_POST["titulo"], $_POST["descricao"], $_POST["autor"], $_SESSION['usuario']["USU_ID"], $_POST["quantidade"]);
        if($resultado){
            echo "<script>
                    alert('Livro cadastrado com sucesso!');
                    window.location.href='../view/listar_livros.php';
                </script>";
        } 
        else {
            echo "<script>
                    alert('Erro ao cadastrar livro!');
                    window.location.href='../view/listar_livros.php';
                </script>";
        }
        exit();
    }

    //BUSCAR DADOS PARA EDITAR LIVRO
    else if(isset($_GET["acao"]) && $_GET["acao"] == "editar_livro"){
        $livro = new Livro();
        $resultados = $livro->buscar_livro_pelo_id($_GET["id"]);

        if(!empty($resultados)) {
            $livro_editar = $resultados[0];
        } else {
            echo "<script>
                    alert('Livro não encontrado!');
                    window.location.href='listar_livros.php';
                </script>";
            exit();
        }
    }

    //EDITAR LIVRO
    if(isset($_POST["editar_livro"])){
        $livro = new Livro();
        $resultado = $livro->editar_livro($_POST["titulo"], $_POST["descricao"], $_POST["autor"], $_GET["id"], $_SESSION['usuario']["USU_ID"]);
        if($resultado){
            echo "<script>
                    alert('Livro atualizado com sucesso!');
                    window.location.href='../view/listar_livros.php';
                </script>";
        } 
        else {
            echo "<script>
                    alert('Erro ao atualizar livro!');
                    window.location.href='../view/listar_livros.php';
                </script>";
        }
        exit();
    }

    //EXCLUIR LIVRO
    else if(isset($_GET["acao"]) && $_GET["acao"] == "excluir_livro"){
        $livro = new Livro();
        $resultado = $livro->excluir_livro($_GET["id"], $_SESSION['usuario']['USU_ID']);
        if($resultado){
            echo "<script>
                    alert('Livro excluído com sucesso!');
                    window.location.href='../view/listar_livros.php';
                </script>";
        } 
        else {
            echo "<script>
                    alert('Erro ao excluir livro!');
                    window.location.href='../view/listar_livros.php';
                </script>";
        }
        exit();
    }
?>