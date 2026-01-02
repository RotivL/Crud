<h1>Editar usuário</h1>
<?php
    $id = $_REQUEST["id"];
    $sql = "SELECT * FROM usuarios WHERE id=" . $id;
    $res = $conn->query($sql);
    $row = $res->fetch_object();
?>
<form action="?page=salvar-usuario" method="POST">
    <input type="hidden" name="acao" value="editar">
    <input type="hidden" name="id" value="<?php print $row->id; ?>">
  <div class="mb-3">
    <label for="nome" class="form-label">Nome</label>
    <input type="text" class="form-control" id="nome" name="nome" value="<?php print $row->nome; ?>" >
  </div>
    <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input type="email" class="form-control" id="email" name="email" value="<?php print $row->email; ?>" >
    </div>
    <div class="mb-3">
        <label for="senha" class="form-label">Senha</label>
        <input type="password" class="form-control" id="senha" name="senha" required>
    </div>
    <div>
        <label for="data_nascimento" class="form-label">Data de Nascimento</label>
        <input type="date" class="form-control" id="data_nascimento" name="data_nascimento" value="<?php print $row->data_nasc; ?>" >
    </div>
    <button type="submit" class="btn btn-primary">Atualizar</button>
  </form>>