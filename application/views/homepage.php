<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>DWS Music - Home</title>
  <style>
    /*Import font dari Google Fonts*/
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&family=Raleway:wght@600&display=swap');

    /*Gaya Dasar Halaman*/
    body {
      margin: 0;
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #ececec, #f9f9f9);
      display: flex;
      justify-content: center;
      align-items: flex-start;
      min-height: 100vh;
      padding: 50px 0;
      color: #222;
    }

    /*Kotak utama semua konten*/
    .container {
      width: 100%;
      max-width: 1200px;
      background: rgba(255,255,255,0.85);
      backdrop-filter: blur(10px);
      border-radius: 15px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      padding: 40px;
      text-align: center;
    }

    /* Teks pembuka */
    .gradient-text {
      font-size: 1.4rem;
      font-weight: 600;
      background: linear-gradient(90deg, #8E2DE2, #4A00E0);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      animation: shine 6s ease-in-out infinite;
      display: inline-block;
    }

    /*subtext di bawah teks pembuka*/
    .subtext {
      font-size: 1.1rem;
      font-weight: 500;
      background: linear-gradient(90deg, #FF512F, #DD2476);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      margin-top: 5px;
      display: inline-block;
    }

    /*Animasi untuk teks berkilau*/
    @keyframes shine {
      0% { background-position: 0% 50%; }
      50% { background-position: 100% 50%; }
      100% { background-position: 0% 50%; }
    }

    /*JUDUL “DAFTAR LAGU”*/
    h2.gradient-title {
      font-size: 30px;
      font-weight: 700;
      letter-spacing: 0.5px;
      background: linear-gradient(90deg, #a14a4a, #d37c7c, #ffb6b9);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      margin: 35px 0;
      position: relative;
      display: inline-block;
      padding-bottom: 10px;
      text-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }

    /*Garis animasi di bawah judul*/
    h2.gradient-title::after {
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
    /*Animasi garis bergerak*/
    @keyframes moveLine {
      0% { width: 40%; opacity: 0.8; }
      50% { width: 65%; opacity: 1; }
      100% { width: 40%; opacity: 0.8; }
    }

    /* Daftar grid untuk kartu lagu */
    .lagu-list {
      display: flex;
      flex-wrap: wrap;
      gap: 25px;
      justify-content: center;
    }

    /* Setiap Kartu lagu */
    .song-card {
      width: 180px;
      height: 180px;
      background: rgba(199,122,122,0.35);
      border: 1px solid rgba(255,255,255,0.6);
      border-radius: 15px;
      box-shadow: 0 3px 8px rgba(0,0,0,0.1);
      transition: all 0.25s ease;
      padding: 10px;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
    }

    /*Efek saat kursor mengarah ke kartu lagu*/
    .song-card:hover {
      background: rgba(199,122,122,0.5);
      transform: translateY(-6px);
      box-shadow: 0 6px 14px rgba(0,0,0,0.15);
    }

    /*Judul lagu di dalam kartu lagu*/
    .song-card h4 {
      margin: 0 0 8px 0;
      color: #222;
      font-size: 15px;
      text-align: center;
    }

    /*Nama penyanyi di bawah judul*/
    .song-card p {
      margin: 0;
      color: #555;
      font-size: 13px;
      text-align: center;
    }

    /*Tombol "Lihat Lirik" di dalam kartu lagu*/
    .lihat-btn {
      margin-top: 10px;
      padding: 6px 12px;
      background: #916e6e;
      color: white;
      border-radius: 6px;
      text-decoration: none;
      font-size: 12px;
    }

    .lihat-btn:hover {
      background: #7b5e5e;
    }
  </style>
</head>

<body>
  <div class="container">
    <!--Teks pembuka dan subtext-->
    <div class="header-text">
      <h3 class="gradient-text">Temukan lirik lagu favoritmu di sini!</h3><br>
      <span class="subtext">Selamat datang di DWS MUSIC</span>
    </div>
    
    <!--Judul "Daftar Lagu"-->
    <h2 class="gradient-title">🎵 Daftar Lagu</h2>
 
    <!--Daftar lagu dalam bentuk kartu-->
    <div class="lagu-list">
      <?php if(!empty($lagu)) ?>
        <?php foreach($lagu as $row) { ?>
          <div class="song-card">
            <h4><?= htmlspecialchars($row->judul_lagu) ?></h4>
            <p><?= htmlspecialchars($row->penyanyi) ?></p>
            <a class="lihat-btn" href="<?= site_url('lagu/detail/'.$row->id_lagu) ?>">Lihat Lirik</a>
          </div>
        <?php } ?>
    </div>
  </div>
</body>
</html>
