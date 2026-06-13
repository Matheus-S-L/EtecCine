<?php
session_start();

if (isset($_SESSION['usuario_nome'])) {
    header('Location: dashboard.php');
    exit();
}

define('EMAIL_CORRETO', 'matheus.lorena@gmail.com');
define('SENHA_CORRETA', '676767');

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    $senha = $_POST['senha'] ?? '';

    if ($email === EMAIL_CORRETO && $senha === SENHA_CORRETA) {
 
        date_default_timezone_set('America/Sao_Paulo');

        $_SESSION['usuario_nome'] = 'Administrador EtecCine';
        $_SESSION['login_data'] = date('d/m/Y');
        $_SESSION['login_hora'] = date('H:i:s');

        header('Location: dashboard.php');
        exit();
    } else {
        $erro = 'E-mail ou senha inválidos!';
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EtecCine</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <style>
        /* CSS nav bar */
        .navbar {
            background-color: #000 !important;
            padding: 10px 20px;
            width: 100%;
        }

        .navbar-brand {
            color: #9400D3 !important;
            font-weight: bold;
            font-size: 1.5rem;
            text-transform: uppercase;
        }

        .navbar-nav .nav-link {
            color: #ccc !important;
            font-weight: normal;
        }

        body {
            background-color: #141414;
            color: #ffffff;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            margin: 0;
        }

        .login-container {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            width: 100%;
        }

        .login-card {
            background-color: #000000;
            padding: 40px;
            border-radius: 8px;
            max-width: 400px; 
            width: 100%;
            border: 1px solid #333;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
        }

        .brand {
            color: #9400D3;
            font-weight: bold;
            font-size: 2rem;
            text-align: center;
            margin-bottom: 30px;
            text-transform: uppercase;
        }
      
        .btn-purple {
            background-color: #9400D3;
            color: white;
            font-weight: bold;
        }
        
        .btn-purple:hover {
            background-color: #7b00b3;
            color: white;
        }

        .form-control {
            background-color: #222;
            border: 1px solid #444;
            color: #fff;
        }

        .form-control:focus {
            background-color: #222;
            color: #fff;
            border-color: #9400D3;
            box-shadow: 0 0 0 0.25rem rgba(148, 0, 211, 0.25);
        }

        /* CSS Footer */
        footer {
            background-color: #000;
            border-top: 2px solid #2a043b;
            padding: 20px;
            text-align: center;
            font-size: 0.8rem;
            color: #777;
            width: 100%;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid">
           <a class="navbar-brand" href="file:///C:/xampp/htdocs/EtecCine/EtecCine/index.html/Tela%20Home.html#em-breve">EtecCine</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup"
                aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
                <div class="navbar-nav ms-auto">
                    <a class="nav-link active" aria-current="page" href="#"></a>
                    <a class="nav-link" href="#"></a>
                </div>
            </div>
        </div>
    </nav>

    <div class="login-container">
        <div class="login-card">
            <div class="brand">EtecCine</div>
            
            <?php if (!empty($erro)): ?>
                <div class="alert alert-danger p-2 text-center" style="font-size: 0.9rem;">
                    <?= $erro; ?>
                </div>
            <?php endif; ?>

            <form action="login.php" method="POST">
                <div class="mb-3">
                    <label for="email" class="form-label">E-mail</label>
                    <input type="email" name="email" id="email" class="form-control" required autocomplete="off">
                </div>
                <div class="mb-4">
                    <label for="senha" class="form-label">Senha</label>
                    <input type="password" name="senha" id="senha" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-purple w-100">Entrar</button>
            </form>
        </div>
    </div>

    <footer>
        <p class="mb-0">&copy; 2026 EtecCine.</p>
    </footer>

</body>
</html>