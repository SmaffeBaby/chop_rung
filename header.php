
    <!DOCTYPE html>
    <html lang="ru">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title><?php bloginfo('name'); ?></title>
        <link rel="stylesheet" href="<?php bloginfo('stylesheet_url'); ?>">
    </head>
    <body>
        <header>
            <h1><?php bloginfo('name'); ?></h1>
            <nav>
                <ul>
                    <li><a href="<?php echo site_url(); ?>">Главная</a></li>
                    <li><a href="<?php echo site_url('/about'); ?>">О компании</a></li>
                    <li><a href="<?php echo site_url('/services'); ?>">Услуги</a></li>
                    <li><a href="<?php echo site_url('/contact'); ?>">Контакты</a></li>
                </ul>
            </nav>
        </header>
    