<?php
    switch ($_REQUEST["acao"]) {
        case 'cadastrar':
            $nome = $_POST["nome"];
            $email = $_POST["email"];
            $senha = password_hash($_POST["senha"], PASSWORD_DEFAULT);
            $data_nasc = $_POST["data_nasc"];

            $sql = "INSERT INTO usuarios (nome, email, senha, data_nasc) VALUES ('{$nome}', '{$email}', '{$senha}', '{$data_nasc}')";
            $res = $conn->query($sql);

            if ($res == true) {
                print "<script>alert('Usuário cadastrado com sucesso!');</script>";
                print "<script>location.href='index.php?page=listar-usuario';</script>";
            } else {
                print "<script>alert('Erro ao cadastrar usuário.');</script>";
                print "<script>location.href='index.php?page=novo-usuario';</script>";
            }
            break;

        case 'editar':
            $id = $_POST["id"];
            $nome = $_POST["nome"];
            $email = $_POST["email"];
            $data_nasc = $_POST["data_nasc"];

            $sql = "UPDATE usuarios SET nome='{$nome}', email='{$email}', senha='{$senha}', data_nasc='{$data_nasc}' WHERE id={$id} ";
            $res = $conn->query($sql);

        if ($res == true) {
            print "<script>alert('Usuário atualizado com sucesso!');</script>";
        } else {
            print "<script>alert('Erro ao atualizar usuário.');</script>";
        }
        print "<script>location.href='index.php?page=listar-usuario';</script>";
        break;

    case 'excluir':
        $id = $_REQUEST["id"];

        $sql = "DELETE FROM usuarios WHERE id=" . $id;
        $res = $conn->query($sql);

        if ($res == true) {
            print "<script>alert('Usuário excluído com sucesso!');</script>";
        } else {
            print "<script>alert('Erro ao excluir usuário.');</script>";
        }
        print "<script>location.href='index.php?page=listar-usuario';</script>";
        break;
    }
?>