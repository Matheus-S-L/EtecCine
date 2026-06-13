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

        .nav-link-btn {
            background-color: #9400D3;
            color: white !important;
            border-radius: 5px;
            padding: 8px 15px;
            font-size: 0.9rem;
            text-decoration: none;
            display: inline-block;
        }

        body {
            background-color: #141414;
            color: #ffffff;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            margin: 0;
        }

        .main-content {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            width: 100%;
        }

        .video-container {
            background-color: #000;
            padding: 20px;
            border-radius: 8px;
            border: 1px solid #333;
            max-width: 800px;
            width: 100%;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
        }

        video {
            width: 100%;
            border-radius: 4px;
            background-color: #000; 
        }

        .timer-alert {
            color: #9400D3;
            font-size: 0.9rem;
            margin-top: 15px;
            font-weight: bold;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="file:///C:/xampp/htdocs/EtecCine/EtecCine/index.html/Tela%20Home.html#em-breve">EtecCine</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup"
                aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
                <div class="navbar-nav me-auto">
                    <a class="nav-link active" href="#em-cartaz"></a>
                    <a class="nav-link" href="#estreia"></a>
                    <a class="nav-link" href="#em-breve"> </a>
                </div>
                <a class="nav-link-btn" href="#">Destaques EtecCine</a>
            </div>
        </div>
    </nav>

    <div class="main-content">
        <div class="video-container">
            <h3 class="mb-3">Trailer Homem-Aranha</h3>
            
            <video id="meuFilme" controls autoplay>
                <source src="../Videos/aranha.mp4" type="video/mp4">
            </video>

            <div class="timer-alert">
                Daqui a 3 minutos, NÃO VAI SOBRAR NADA PARA O, BETA !!
            </div>
        </div>
    </div>

<script>
    const video = document.getElementById('meuFilme');
    const tempoLimite = 180; // 3 minutos em segundos


    video.addEventListener('timeupdate', function() {
        if (video.currentTime >= tempoLimite) {
            video.pause(); 
            alert("Seu tempo de 3 minutos acabou! Faça login novamente para reassistir.");
            window.location.href = 'expulsar.php';
        }
    });
    

    setTimeout(function() {
        window.location.href = 'expulsar.php';
    }, 180000); 
</script>

</body>
</html>