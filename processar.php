<?php
  $nome       = $_POST['nome'];
  $email      = $_POST['email'];
  $curso      = $_POST['curso'];
  $depoimento = $_POST['depoimento'];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title>Enviado!</title>
</head>
<body>

  <h1>Depoimento recebido!</h1>
  <p><strong>Nome:</strong> <?= $nome ?></p>
  <p><strong>E-mail:</strong> <?= $email ?></p>
  <p><strong>Curso:</strong> <?= $curso ?></p>
  <p><strong>Depoimento:</strong> <?= $depoimento ?></p>

  <a href="index.html">Voltar</a>

</body>
</html>