<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php bloginfo('name'); ?></title>
    <link rel="stylesheet" href="<?php bloginfo('stylesheet_url'); ?>">
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }
        header {
            position: fixed;
            top: 0;
            left: 0;
            width: 80%;
            background: #333;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px 20px;
            z-index: 1000;
            box-shadow: 0px 2px 5px rgba(0, 0, 0, 0.2);
            border-radius: 30px;
        }
        header div {
            display: flex;
            align-items: center;
        }
        header img {
            height: 90px;
            margin-right: 20px;
        }
        nav ul {
            list-style: none;
            padding: 0;
            margin: 0;
            display: flex;
            gap: 25px;
        }
        nav ul li {
            display: inline;
        }

        @font-face {
            font-family: 'MaCherie';
            src: url('<?php echo get_template_directory_uri(); ?>/fonts/macherie.otf') format('opentype');
            font-weight: normal;
            font-style: normal;
        }

        nav ul li a {
            color: #fff;
            text-decoration: none;
            padding: 5px 10px;
            transition: background 0.3s;
            font-family: 'MaCherie';
        }
        nav ul li a:hover {
            background: #240f10;
            border-radius: 35px;
        }
        main {
            margin-top: 80px; /* Отступ для фиксированного хедера */
        }

        .header_1 {
            position: fixed;
            top: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 80%;
            background: url('wp-content/themes/rung_theme/image/background_header.svg') no-repeat center center;
            background-size: cover; /* или contain, в зависимости от требуемого эффекта */
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px 20px;
            z-index: 1000;
            box-shadow: 0px 2px 5px rgba(0, 0, 0, 0.2);
            border-radius: 30px;
            margin-top: 10px;
        }

        .rung_logo {
            transition: filter 0.3s ease, transform 0.3s ease; /* Плавный переход */
        }

        .rung_logo:hover {
            filter: brightness(1.5); /* Логотип становится светлее */
            transform: scale(1.05); /* Небольшое увеличение размера для визуального эффекта */
        }

        .whahedder {
            margin-top: -10px;
        }

        @media (max-width: 768px) {
            nav ul {
                align-items: center;
                gap: 0px !important;
            }
            .header_1 {
                margin-top: 30px;
            }
        }
        @media (max-width: 1980px) and (min-width: 769px){
            nav ul li a {
                font-size: 22px;
            }
        }



    </style>
</head>
<body>
<header class="header_1 hidden">
    <div>
        <a href="<?php echo site_url(); ?>">
            <img class="rung_logo" src="<?php echo get_template_directory_uri(); ?>/image/rungtheme 2 1.svg" alt="Логотип РУНГ">
        </a>
    </div>
    <nav>
        <ul class="header_items">
            <li><a href="#main-card">Главная</a></li>
            <li><a href="#services_id">Услуги</a></li>
            <li><a href="#footer">Контакты</a></li>
            <a href="tel:8(495)999-73-61" class="cta whatsapp whahedder" target="_blank">Связаться в WhatsApp</a>
        </ul>
    </nav>
</header>

<main>
