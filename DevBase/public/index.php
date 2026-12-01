<?php
// Importa a classe da conexão
require_once __DIR__ . "/../config/database.php";
// Define a mensagem inicial
$mensagem = "";
// Define a cor inicial do alerta
$tipo = "success";
// Inicia a tentativa de conexao
try {
    $database = new Database();
    $conexao = $database->conectar();
    $mensagem = "Conexão realizada com sucesso!";

} catch(PDOException $erro) {
    erro_log($erro->getMessage());
    $mensagem = "Não foi possível conectar ao Banco.";
    $tipo = "danger";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DevBase</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="card shadow">
            <div class="card-body p-5">
                <h1 class="text-primary">
                    DevBase
                </h1>
                <p class="text-secondary">
                    Plataforma de Desenvolvimento Web
                </p>
                <hr>
                <div class="alert alert-<?= $tipo ?>">
                    <? htmlspecialchars(
                        $mensagem,
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>
            </div>
            <p>
                Técnico em Desenvolvimento de Sistemas
            </p>
            <span class="badge bg-primary">
                Versão 0.1
            </span>
        </div>
    </div>   
    
</body>
</html>