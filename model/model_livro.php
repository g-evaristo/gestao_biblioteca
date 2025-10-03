<?php
    require_once "../config/db.php";
    require_once "model_acervo.php";
    require_once "model_logs.php";

    class Livro{
        public function cadastrar_livro($titulo, $descricao, $autor, $fk_usu_id) {
            $conn = Database::getConnection();
            $insert = $conn->prepare("INSERT INTO LIVRO (LIVRO_TITULO, LIVRO_DESCRICAO, LIVRO_AUTOR, FK_USU_ID) VALUES (?, ?, ?, ?)");
            $insert->bind_param("sssi", $titulo, $descricao, $autor, $fk_usu_id);
            $success = $insert->execute();

            if($success){
                $livro_id = $conn->insert_id;

                $acervo = new Acervo();
                $acervo->adicionar_acervo(0,$fk_usu_id,$livro_id);

                $logs = new Logs();
                $logs->cadastrar_logs("LIVRO <br> ID: ".$livro_id." <br> TITULO: ".$titulo." <br> AÇÃO: Cadastrado! <br> ID USUÁRIO: ".$fk_usu_id);
            }

            $insert->close();
            return $success;
        }

        public function listar_livros() {
            $conn = Database::getConnection();
            $sql = "SELECT      L.LIVRO_ID,
                                L.LIVRO_TITULO,
                                L.LIVRO_DESCRICAO,
                                L.LIVRO_AUTOR,
                                A.ACERVO_QUANTIDADE,
                                U.USU_NOME,
                                U.USU_EMAIL
                    FROM        LIVRO L
                    JOIN        USUARIO U ON L.FK_USU_ID = U.USU_ID
                    JOIN        ACERVO A ON L.LIVRO_ID = A.FK_LIVRO_ID
                    ORDER BY    L.LIVRO_TITULO";
            $result = $conn->query($sql);
            return $result->fetch_all(MYSQLI_ASSOC);
        }

        public function excluir_livro($livro_id, $fk_usu_id) {
            $conn = Database::getConnection();
            $delete = $conn->prepare("DELETE FROM LIVRO WHERE LIVRO_ID = ?");
            $delete->bind_param("i", $livro_id);

            $logs = new Logs();
            $logs->cadastrar_logs("LIVRO <br> ID: ".$livro_id." <br> AÇÃO: Excluído! <br> ID USUÁRIO: ".$fk_usu_id);
            
            $success = $delete->execute();
            $delete->close();
            return $success;
        }

        public function buscar_livro_pelo_id($id) {
            $conn = Database::getConnection();
            $select = $conn->prepare("SELECT        L.LIVRO_ID,
                                                    L.LIVRO_TITULO,
                                                    L.LIVRO_DESCRICAO,
                                                    L.LIVRO_AUTOR,
                                                    A.ACERVO_QUANTIDADE,
                                                    U.USU_NOME,
                                                    U.USU_EMAIL
                                        FROM        LIVRO L
                                        JOIN        USUARIO U ON L.FK_USU_ID = U.USU_ID
                                        JOIN        ACERVO A ON L.LIVRO_ID = A.FK_LIVRO_ID
                                        WHERE       L.LIVRO_ID = ?
                                        ORDER BY    L.LIVRO_TITULO");
            $select->bind_param("i", $id);
            $select->execute();
            $result = $select->get_result();
            $livro = $result->fetch_all(MYSQLI_ASSOC);
            $select->close();
            return $livro;
        }

        public function editar_livro($titulo, $descricao, $autor, $livro_id, $fk_usu_id) {
            $conn = Database::getConnection();
            $insert = $conn->prepare("UPDATE LIVRO SET LIVRO_TITULO = ?, LIVRO_DESCRICAO = ?, LIVRO_AUTOR = ? WHERE LIVRO_ID = ?");
            $insert->bind_param("sssi", $titulo, $descricao, $autor, $livro_id);
            $success = $insert->execute();

            if($success){
                $logs = new Logs();
                $logs->cadastrar_logs("LIVRO <br> ID: ".$livro_id." <br> TITULO: ".$titulo." <br> AÇÃO: Editado! <br> ID USUÁRIO: ".$fk_usu_id);
            }

            $insert->close();
            return $success;
        }

        public function filtrar_livro($campo) {
            $conn = Database::getConnection();
            $select = $conn->prepare("SELECT        L.LIVRO_ID,
                                                    L.LIVRO_TITULO,
                                                    L.LIVRO_DESCRICAO,
                                                    L.LIVRO_AUTOR,
                                                    A.ACERVO_QUANTIDADE,
                                                    U.USU_NOME,
                                                    U.USU_EMAIL
                                        FROM        LIVRO L
                                        JOIN        USUARIO U ON L.FK_USU_ID = U.USU_ID
                                        JOIN        ACERVO A ON L.LIVRO_ID = A.FK_LIVRO_ID
                                        WHERE       L.LIVRO_TITULO LIKE ?
                                        ORDER BY    L.LIVRO_TITULO");
            $termo = "%" . $campo . "%";
            $select->bind_param("s", $termo);
            $select->execute();
            $result = $select->get_result();
            $livros = $result->fetch_all(MYSQLI_ASSOC);
            $select->close();
            return $livros;
        }
    }
?>