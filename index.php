<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login - Expert</title>
    <link rel="stylesheet" href="app/css/login.css" />
    <script defer src="script.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
</head>

<body>
    <div class="container">
        <div class="login-box">
            <h2>Bem-vindo 👋</h2>
            <p>Faça login para continuar</p>
            <form id="loginForm">
                <div class="input-group">
                    <label for="email">Email</label>
                    <input type="text" id="email" placeholder="Usuario do sistema expert" oninput="this.value = this.value.toUpperCase()" required />
                </div>
                <div class="input-group">
                    <label for="password">Senha</label>
                    <div class="password-wrapper">
                        <input type="password" id="password" placeholder="••••••••" required />
                        <span id="togglePassword">👁️</span>
                    </div>
                </div>
                <button type="submit">Entrar</button>
                <span id="avisos"></span>
                <a href="#" class="forgot">Esqueci minha senha</a>
            </form>
        </div>
    </div>

    <script>
        // script.js
        document.getElementById('togglePassword').addEventListener('click', function() {
            const passwordInput = document.getElementById('password');
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            this.textContent = type === 'password' ? '👁️' : '🙈';
        });

        document.getElementById('loginForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            const response = await fetch('src/api/login.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded'
                },
                body: new URLSearchParams({
                    login: document.getElementById('email').value,
                    senha: document.getElementById('password').value
                })
            });
            const res = await response.json();

            if (res.status == 'success') {
                document.getElementById('avisos').textContent = res.result;
                document.getElementById('avisos').classList.add('success');

                setTimeout(() => {
                    document.getElementById('avisos').textContent = '';
                    document.getElementById('avisos').classList.remove('success');
                    window.location.href = 'public/';
                }, 3000);
            } else {
                document.getElementById('avisos').textContent = res.result;
                document.getElementById('avisos').classList.add('danger');

                setTimeout(() => {
                    document.getElementById('avisos').textContent = '';
                    document.getElementById('avisos').classList.remove('danger');
                }, 3000);
            }
            console.log(res);
        });
    </script>
</body>

</html>