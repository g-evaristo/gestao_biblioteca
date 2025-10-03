<?php
    require_once "../config/db.php";
    require_once "model_logs.php";

    class Acervo{
        public function adicionar_acervo($quantidade, $fk_usu_id, $fk_livro_id) {
            $conn = Database::getConnection();
            $insert = $conn->prepare("INSERT INTO ACERVO (ACERVO_QUANTIDADE, FK_LIVRO_ID) VALUES (?, ?)");
            $insert->bind_param("ii", $quantidade, $fk_livro_id);
            $success = $insert->execute(); 
            $insert->close();
            return $success;
        }
        public function atualizar_acervo($quantidade, $fk_livro_id, $fk_usu_id) {
            $conn = Database::getConnection();
            $update = $conn->prepare("UPDATE ACERVO SET ACERVO_QUANTIDADE = ? WHERE FK_LIVRO_ID = ?");
            $update->bind_param("ii", $quantidade, $fk_livro_id);
            $success = $update->execute();

            if($success){
                $logs = new Logs();
                $logs->cadastrar_logs("Livro <br> ID: ".$fk_livro_id." <br> AÇÃO: Estoque editado <br> NOVA QTD: ".$quantidade."<br> ID USUÁRIO: ".$fk_usu_id);
            }
            $update->close();
            return $success;
        }
    }
?>