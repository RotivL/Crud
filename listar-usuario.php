<h1>Lista de usuários</h1>
<?php
    $sql = "SELECT * FROM usuarios";
    $res = $conn->query($sql);
    $qtd = $res->num_rows;

    if ($qtd > 0) {
        print "<table class='table table-striped table-hover table-bordered'>";
        print "<tr>";
        print "<th>ID</th>";
        print "<th>Nome</th>";
        print "<th>Email</th>";
        print "<th>Data de Nascimento</th>";
        print "<th>Ações</th>";
        print "</tr>";

        while ($row = $res->fetch_object()) {
            print "<tr>";
            print "<td>" . $row->id . "</td>";
            print "<td>" . $row->nome . "</td>";
            print "<td>" . $row->email . "</td>";
            print "<td>" . $row->data_nasc . "</td>";
            print "<td>
                    <button class='btn btn-success' onclick=\"location.href='index.php?page=editar-usuario&id=" . $row->id . "';\">Editar</button>

                    <button class='btn btn-danger' onclick=\"if(confirm('Tem certeza que deseja excluir?')){location.href='index.php?page=salvar-usuario&acao=excluir&id=" . $row->id . "';}else{false;}\">Excluir</button>
                    
                   </td>";
            print "</tr>";
        }

        print "</table>";
    } else {
        print "<p class='alert alert-danger'>Nenhum usuário cadastrado!</p>";
    }
?>