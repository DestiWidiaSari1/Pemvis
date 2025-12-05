<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?php echo isset($title) ? $title . ' - DWS MUSIC' : 'DWS MUSIC'; ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>

        *{
            margin: 0;
            padding: 0;
            box-sizing: border-box;

        }
        /* ======== RESET & BODY ======== */
        html, body {
            height: 100%;
            margin: 0 !important;
            padding: 0 !important;
            display: flex;
            flex-direction: column;
            font-family: Arial, Helvetica, sans-serif;
            background: linear-gradient(135deg, #f2f2f2, #ffffff);
            color: #222;
        }

        /* ======== HEADER ======== */
        header {
            background: rgba(255,255,255,0.8);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(0,0,0,0.05);
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            position: sticky;
            top: 0;
            z-index: 10;
            width: 100%;
        }

        .header-inner {
            max-width: 1200px;
            margin: 0 auto;
            padding: 18px 40px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .logo {
            font-size: 24px;
            font-weight: 800;
            background: linear-gradient(45deg, #6a11cb, #2575fc);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            text-shadow: 0px 2px 5px rgba(0,0,0,0.1);
            display: flex;
            align-items: center;
            gap: 6px;
        }

        nav a {
            margin-left: 18px;
            text-decoration: none;
            color: #333;
            font-weight: 500;
            transition: all 0.2s ease;
        }

        nav a:hover {
            color: #916e6e;
            transform: translateY(-2px);
        }

        /* ======== MAIN CONTAINER ======== */
        .content-wrapper {
            flex: 1;
            display: flex;
            flex-direction: column;
            margin: 0;
        }

        .container {
            flex: 1;
            width: 100%;
            max-width: none;
            margin: 0;
            padding: 40px 0;
            background: none;
            box-shadow: none;
            border-radius: 0;
        }

        .lagu-list {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 30px; 
            padding: 0 5%;
        }

        .song-card {
            flex: 1 1 250%;
            max-width: 280px;
            background: #e8caca;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
        }
        .song-card:hover {
            background: #d4a5a5;
            transform: translateY(-8px);
        }

        /* ======== FOOTER ======== */
        footer {
            background: rgba(255,255,255,0.9);
            backdrop-filter: blur(10px);
            text-align: center;
            padding: 15px 0;
            color: #777;
            font-size: 13px;
            border-top: 1px solid rgba(0,0,0,0.05);
            box-shadow: 0 -2px 8px rgba(0,0,0,0.03);
            width: 100%;
            margin-top: auto;
            position: relative;
        }
        /* ======== RESPONSIVE ======== */
            body, html {
                margin: 0;
                padding: 0;
                width: 100%;
                overflow-x: hidden;
        }

            .content-wrapper,
            .container {
                width: 100vw !important;
                max-width: 100vw !important;
                margin: 0 !important;
                padding-left: 0 !important;
                padding-right: 0 !important;
                box-sizing: border-box;
                background: none;
        }

            .lagu-list {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); 
                gap: 30px;
                padding: 40px;
                width: 100%;
                box-sizing: border-box;
                justify-items: center;
        }

            main, section {
                width: 100%;
                border-radius: 0 !important;
                box-shadow: none !important;
        }
</style>


    </style>
</head>
<body class="has-fixed-footer">

<header>
    <div class="header-inner">
        <div class="logo">
            <span>🎵</span> 
            <span>DWS MUSIC</span>
        </div>
        <nav>
            <a href="<?php echo site_url('lagu'); ?>">Home</a>
            <a href="<?php echo site_url('lagu/lirik_populer'); ?>">Lirik Populer</a>
            <a href="<?php echo site_url('lagu/cari_lirik'); ?>">Cari Lirik</a>
            <a href="<?php echo site_url('lagu/kontak'); ?>">Kontak</a>
        </nav>
    </div>
</header>

<div class="content-wrapper">
