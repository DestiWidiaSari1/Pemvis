<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Lirik Populer - DWS MUSIC</title>
  <style>
    html, body {
      height: 100%;
      margin: 0;
      font-family: Arial, Helvetica, sans-serif;
      background: linear-gradient(135deg, #ececec, #f9f9f9);
      color: #222;
      display: flex;
      flex-direction: column;
    }

    .container {
      flex: 1;
      max-width: 900px;
      margin: 60px auto;
      background: rgba(255, 255, 255, 0.92);
      border-radius: 20px;
      box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
      padding: 40px 50px;
      text-align: center;
      backdrop-filter: blur(8px);
    }

    h2 {
      font-size: 30px;
      font-weight: 700;
      letter-spacing: 0.5px;
      background: linear-gradient(90deg, #a14a4a, #d37c7c, #ffb6b9);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      margin-bottom: 35px;
      position: relative;
      display: inline-block;
      padding-bottom: 10px;
      text-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }

    h2::after {
      content: "";
      position: absolute;
      left: 50%;
      bottom: 0;
      transform: translateX(-50%);
      width: 60%;
      height: 4px;
      background: linear-gradient(90deg, #ff6b6b, #c77a7a, #ffb6b9);
      border-radius: 4px;
      animation: moveLine 3s infinite linear;
    }

    @keyframes moveLine {
      0% { width: 40%; opacity: 0.8; }
      50% { width: 65%; opacity: 1; }
      100% { width: 40%; opacity: 0.8; }
    }

    ul {
      list-style: none;
      padding: 0;
      margin: 0 auto 60px auto;
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 25px;
      width: 100%;
    }

    li {
      display: flex;
      align-items: center;
      background: rgba(199, 122, 122, 0.15);
      border-radius: 15px;
      padding: 18px 20px;
      transition: all 0.25s ease;
      box-shadow: 0 3px 8px rgba(0, 0, 0, 0.08);
      width: 90%;
      max-width: 750px;
    }

    li:hover {
      background: rgba(199, 122, 122, 0.25);
      transform: translateY(-5px);
      box-shadow: 0 6px 15px rgba(0, 0, 0, 0.15);
    }

    .album-cover {
      width: 100px;
      height: 100px;
      border-radius: 12px;
      object-fit: cover;
      margin-right: 20px;
      flex-shrink: 0;
    }

    .lagu-info {
      flex-grow: 1;
      text-align: left;
    }

    .lagu-info a {
      text-decoration: none;
      color: #333;
      font-weight: bold;
      font-size: 18px;
    }

    .lagu-info a:hover {
      color: #a14a4a;
    }

    .penyanyi {
      color: #777;
      font-size: 15px;
      margin-top: 3px;
    }

    .star {
      font-size: 18px;
      color: gold;
      margin-left: 10px;
      min-width: 60px;
      text-align: right;
    }

    footer {
      text-align: center;
      margin-top: auto;
      padding: 15px 0;
      color: #777;
      font-size: 13px;
    }

    @media (max-width: 768px) {
    li {
      flex-direction: column;
      align-items: center;
      text-align: center;
    }

    .album-cover {
      margin: 0 0 10px 0;
    }

     .star {
       margin-top: 5px;
    }
    }

    footer {
      text-align: center;
      margin-top: auto;
      padding: 15px 0;
      color: #777;
      font-size: 13px;
      background: transparent
    }

    @media (max-width: 768px) {
    ul {
      grid-template-columns: 1fr;
    }
    }
  </style>
</head>
<body>
<div class="container">
  <h2>🎵 Lirik Populer</h2>

  <?php if (isset($populer) && !empty($populer)): ?>
    <ul>
      <?php foreach ($populer as $lagu): ?>
        <li>
            <img src="<?php echo base_url('assets/album/' . $lagu->foto_album); ?>" 
            alt="Album <?php echo htmlspecialchars($lagu->judul_lagu); ?>" 
            class="album-cover">
        <div class="lagu-info">
            <a href="<?php echo site_url('lagu/detail/' . $lagu->id_lagu); ?>">
                <?php echo htmlspecialchars($lagu->judul_lagu); ?>
            </a>
            <div class="penyanyi"><?php echo htmlspecialchars($lagu->penyanyi); ?></div>
        </div>
        <div class="star">★ <?php echo $lagu->jumlah_dilihat; ?> </div>
        </li>
      <?php endforeach; ?>
    </ul>
  <?php else: ?>
    <p style="text-align:center;color:#777;">Belum ada lagu populer saat ini.</p>
  <?php endif; ?>
</div>
</body>
</html>
