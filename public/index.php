<?php
require_once __DIR__ . '/../vendor/autoload.php';
$dadosEmpresa = new App\controles\Empresa;
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../app/css/public.css">
    <title>Expert Sistemas</title>
</head>

<body>

    <div class="container">
        <h1>Bem vindo</h1>
        <h2><?php echo $dadosEmpresa->RazaoSocial ?></h2>
        <div class="content">
            <div class="card">
                <a href="venda">Fazer Venda</a>
            </div>

            <div class="card">
                <a href="venda">Fazer Comanda</a>
            </div>

            <div class="card">
                <a href="venda">Fazer OS</a>
            </div>
        </div>
    </div>

</body>

</html>