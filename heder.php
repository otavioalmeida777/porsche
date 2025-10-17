<?php
// Configurações e imports
require_once 'config/url.php';
require_once 'config/process.php';

// Limpar mensagem de sessão
$printMsg = '';
if (isset($_SESSION['msg']) && !empty($_SESSION['msg'])) {
    $printMsg = $_SESSION['msg'];
    $_SESSION['msg'] = '';
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Porsche - Excellence in Motion</title>
    
    <!-- BOOTSTRAP -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.5.3/css/bootstrap.min.css" 
          integrity="sha512-oc9+XSs1H243/FRN9Rw62Fn8EtxjEYWHXRvjS43YtueEewbS6ObfXcJNyohjHqVKFPoXXUxwc+q1K7Dee6vv9g==" 
          crossorigin="anonymous" />
    
    <!-- FONT AWESOME -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/css/all.min.css" 
          integrity="sha512-+4zCK9k+qNFUR5X+cKL9EIR+ZOhtIloNl9GIKS57V1MyNsYpYcUrUeQc9vNfzsWfV28IaLL3i96P9sdNyeRssA==" 
          crossorigin="anonymous" />
    
    <!-- GOOGLE FONTS -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- CSS CUSTOMIZADO -->
    <link rel="stylesheet" href="<?= htmlspecialchars($BASE_URL) ?>css/styles.css">
    
    <style>
        :root {
            --porsche-red: #d5001c;
            --porsche-black: #000000;
            --porsche-gray: #2e2e2e;
            --porsche-light-gray: #f5f5f5;
            --porsche-silver: #c0c0c0;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #fff;
            color: var(--porsche-black);
            line-height: 1.6;
        }
        
        /* NAVEGAÇÃO */
        .navbar-porsche {
            background-color: var(--porsche-black) !important;
            padding: 15px 0;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            border-bottom: 3px solid var(--porsche-red);
        }
        
        .navbar-brand img {
            transition: transform 0.3s ease;
            height: 40px;
        }
        
        .navbar-brand img:hover {
            transform: scale(1.05);
        }
        
        .nav-link {
            color: #fff !important;
            font-weight: 500;
            margin: 0 10px;
            padding: 8px 16px !important;
            border-radius: 4px;
            transition: all 0.3s ease;
            position: relative;
        }
        
        .nav-link:hover {
            color: var(--porsche-red) !important;
            background-color: rgba(255,255,255,0.1);
        }
        
        .nav-link::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: 0;
            left: 50%;
            background-color: var(--porsche-red);
            transition: all 0.3s ease;
        }
        
        .nav-link:hover::after {
            width: 80%;
            left: 10%;
        }
        
        .navbar-toggler {
            border-color: var(--porsche-red);
        }
        
        .navbar-toggler-icon {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' width='30' height='30' viewBox='0 0 30 30'%3e%3cpath stroke='rgba%28213, 0, 28, 1%29' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
        }
        
        /* HERO SECTION */
        .hero-section {
            background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('https://images.unsplash.com/photo-1503376780353-7e6692767b70?ixlib=rb-1.2.1&auto=format&fit=crop&w=1950&q=80');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 120px 0 80px;
            text-align: center;
            margin-bottom: 50px;
        }
        
        .hero-title {
            font-size: 3.5rem;
            font-weight: 700;
            margin-bottom: 20px;
            text-transform: uppercase;
            letter-spacing: 2px;
        }
        
        .hero-subtitle {
            font-size: 1.2rem;
            max-width: 600px;
            margin: 0 auto 30px;
            opacity: 0.9;
        }
        
        .btn-porsche {
            background-color: var(--porsche-red);
            color: white;
            border: none;
            padding: 12px 30px;
            font-weight: 600;
            border-radius: 4px;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .btn-porsche:hover {
            background-color: #b30017;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(213, 0, 28, 0.3);
        }
        
        /* CONTEÚDO PRINCIPAL */
        .main-content {
            min-height: calc(100vh - 200px);
        }
        
        .section-title {
            font-size: 2rem;
            font-weight: 600;
            margin-bottom: 30px;
            position: relative;
            padding-bottom: 15px;
            text-align: center;
        }
        
        .section-title::after {
            content: '';
            position: absolute;
            width: 80px;
            height: 3px;
            background-color: var(--porsche-red);
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
        }
        
        /* CARDS */
        .card-porsche {
            border: none;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            margin-bottom: 30px;
        }
        
        .card-porsche:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.15);
        }
        
        .card-porsche-header {
            background-color: var(--porsche-black);
            color: white;
            padding: 15px 20px;
            font-weight: 600;
        }
        
        .card-porsche-body {
            padding: 25px;
        }
        
        /* ALERTAS */
        .alert-porsche {
            border-radius: 8px;
            border: none;
            padding: 15px 20px;
            margin-bottom: 30px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.08);
        }
        
        .alert-info {
            background-color: #e3f2fd;
            color: #0d47a1;
            border-left: 4px solid #2196f3;
        }
        
        /* FOOTER */
        .footer-porsche {
            background-color: var(--porsche-black);
            color: white;
            padding: 40px 0 20px;
            margin-top: 50px;
        }
        
        .footer-logo {
            height: 40px;
            margin-bottom: 20px;
        }
        
        .footer-title {
            font-size: 1.2rem;
            font-weight: 600;
            margin-bottom: 20px;
            color: var(--porsche-silver);
        }
        
        .footer-links a {
            color: #aaa;
            display: block;
            margin-bottom: 10px;
            transition: color 0.3s ease;
            text-decoration: none;
        }
        
        .footer-links a:hover {
            color: var(--porsche-red);
        }
        
        .social-icons a {
            display: inline-block;
            width: 40px;
            height: 40px;
            background-color: #333;
            border-radius: 50%;
            text-align: center;
            line-height: 40px;
            margin-right: 10px;
            transition: all 0.3s ease;
        }
        
        .social-icons a:hover {
            background-color: var(--porsche-red);
            transform: translateY(-3px);
        }
        
        .copyright {
            border-top: 1px solid #333;
            padding-top: 20px;
            margin-top: 30px;
            text-align: center;
            color: #777;
            font-size: 0.9rem;
        }
        
        /* RESPONSIVIDADE */
        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.5rem;
            }
            
            .section-title {
                font-size: 1.8rem;
            }
        }
    </style>
</head>
<body>
    <header>
        <nav class="navbar navbar-expand-lg navbar-dark navbar-porsche">
            <div class="container">
                <a class="navbar-brand" href="<?= htmlspecialchars($BASE_URL) ?>index.php">
                    <!-- Logo Porsche SVG -->
                    <svg width="140" height="40" viewBox="0 0 140 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M40 20C40 31.0457 31.0457 40 20 40C8.9543 40 0 31.0457 0 20C0 8.9543 8.9543 0 20 0C31.0457 0 40 8.9543 40 20Z" fill="#D5001C"/>
                        <path d="M25.5 12H21.5L17 28H21L22 24H25L26 28H30L25.5 12ZM22.5 20L23.5 16H24.5L25.5 20H22.5Z" fill="white"/>
                        <text x="50" y="28" font-family="Poppins" font-size="24" font-weight="700" fill="white">PORSCHE</text>
                    </svg>
                </a>
                
                <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" 
                        aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ml-auto">
                        <li class="nav-item">
                            <a class="nav-link" href="<?= htmlspecialchars($BASE_URL) ?>index.php">
                                <i class="fas fa-car mr-1"></i>Veículos
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= htmlspecialchars($BASE_URL) ?>create.php">
                                <i class="fas fa-plus-circle mr-1"></i>Adicionar Contato
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">
                                <i class="fas fa-info-circle mr-1"></i>Sobre
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">
                                <i class="fas fa-phone mr-1"></i>Contato
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <h1 class="hero-title">Porsche - Excellence in Motion</h1>
            <p class="hero-subtitle">Descubra a combinação perfeita entre desempenho, luxo e inovação. Cada veículo Porsche é uma obra-prima da engenharia automotiva.</p>
            <a href="<?= htmlspecialchars($BASE_URL) ?>index.php" class="btn btn-porsche">Explorar Veículos</a>
        </div>
    </section>

    <!-- Container principal -->
    <main class="main-content">
        <div class="container">
            <?php if (!empty($printMsg)): ?>
                <div class="alert alert-info alert-porsche alert-dismissible fade show" role="alert">
                    <?= htmlspecialchars($printMsg) ?>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            <?php endif; ?>