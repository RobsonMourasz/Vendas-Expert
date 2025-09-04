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
        <div class="content" id="menu">
            <div class="card">
                <a href="venda">Fazer Venda</a>
            </div>

            <div class="card">
                <a href="comanda">Fazer Comanda</a>
            </div>

            <div class="card">
                <a href="os">Fazer OS</a>
            </div>
        </div>

        <?php
        if (isset($_GET['page']) && !empty($_GET['page'])) {
            $url = __DIR__ . '/page/' . $_GET['page'] . '.php';
            if (!file_exists($url)) {
                //include_once $url;
                echo $url;
            }
        }
        ?>
        <div class="content d-none" id="venda">
            <?php
            if (file_exists($url) &&  $_GET['page'] === 'venda') {
                include_once $url;
            }
            ?>
        </div>

        <div class="content d-none" id="comanda">
            <?php
            if (file_exists($url) &&  $_GET['page'] === 'comanda') {
                include_once $url;
            }
            ?>
        </div>

        <div class="content d-none" id="os">
            <?php
            if (file_exists($url) &&  $_GET['page'] === 'os') {
                include_once $url;
            }
            ?>
        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", () => {
            // Só depois limpa a URL
            window.history.replaceState({}, "", window.location.pathname);
        });

        const btn = document.querySelectorAll('#menu .card a');
        btn.forEach(click => {
            click.addEventListener('click', e => {
                e.preventDefault();
                const selecionou = e.target.getAttribute('href');
                document.querySelectorAll('.content').forEach(content => {
                    content.classList.add('d-none');
                })
                document.getElementById(selecionou).classList.remove('d-none');
            })
        });
    </script>

    <script src="../"></script>
</body>

</html>