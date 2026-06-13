<?php
session_start();

if (!isset($_SESSION['usuario_nome'])) {
    header('Location: login.php');
    exit();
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
        body {
            background-color: #141414;
            color: #ffffff;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }
        .welcome-card {
            background-color: #000;
            border-radius: 8px;
            padding: 40px;
            max-width: 600px;
            width: 100%;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
            border: 1px solid #333;
            text-align: center;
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
    </style>
</head>
<body>

<div class="welcome-card">
    <h1 class="mb-4">Bem-vindo, Beta ! <span class="highlight"><?= htmlspecialchars($_SESSION['usuario_nome']); ?></span>!</h1>
    
    <hr style="border-color: #333;">
    
    <div class="my-4 text-start bg-dark p-3 rounded" style="border-left: 4px solid #9400D3;">
        <p class="mb-2"><strong>Dados</strong></p>
        <p class="mb-1"><strong>Data de Acesso:</strong> <?= $_SESSION['login_data']; ?></p>
        <p class="mb-0"> <strong>Horário de Login:</strong> <?= $_SESSION['login_hora']; ?>h</p>
    </div>

    <div class="d-flex justify-content-center gap-3 mt-2">
        <a href="http://localhost/EtecCine/EtecCine/index.php/assistir.php" class="btn btn-purple px-4">Assistir</a>
        <a href="logout.php" class="btn btn-outline-danger px-4">(Sair)</a>
    </div>
</div>

</body>
</html>