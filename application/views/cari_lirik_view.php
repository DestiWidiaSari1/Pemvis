<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Cari Lirik Lagu - DWS MUSIC</title>
  <style>

/* Gaya dasar untuk halaman */
html, body {
  height: 100%;
  margin: 0;
  font-family: Arial, Helvetica, sans-serif;
  background: linear-gradient(135deg, #ececec, #f9f9f9);
  color: #222;
  display: flex;
  flex-direction: column;
}

/* Kotak utama semua konten */
.container {
  flex: 1;
  max-width: 1000px;
  margin: 60px auto 20px auto;
  background: rgba(255, 255, 255, 0.92);
  border-radius: 20px;
  box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
  padding: 40px 50px;
  text-align: center;
  backdrop-filter: blur(8px);
}

/* Judul halaman */
h2 {
  font-size: 30px;
  font-weight: 700;
  background: linear-gradient(90deg, #a14a4a, #d37c7c, #ffb6b9);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  margin-bottom: 35px;
  position: relative;
  display: inline-block;
  padding-bottom: 10px;
  text-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

/* Garis bawah dekoratif pada judul */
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
}

/* Form pencarian */
form {
  margin-bottom: 40px;
}

/* Input Pencarian */
input[type="text"] {
  width: 50%;
  padding: 10px;
  border: 2px solid #c77a7a;
  border-radius: 8px;
  outline: none;
}

/* Tombol Cari */
button {
  padding: 10px 20px;
  background: #a14a4a;
  color: white;
  border: none;
  border-radius: 8px;
  cursor: pointer;
  transition: background 0.3s;
}

button:hover {
  background: #c77a7a;
}

/* Daftar hasil pencarian */
.lagu-list {
  display: flex;
  flex-direction: column;`
  align-items: center;
  justify-self: center;
  gap: 25px;
}

 /* Kartu tiap lagu */
.lagu-card {
  margin: 0 auto;
  background: rgba(199, 122, 122, 0.15);
  border-radius: 15px;
  box-shadow: 0 3px 8px rgba(0, 0, 0, 0.08);
  padding: 25px;
  width: 100%;
  max-width: 600px;
  transition: 0.3s;
  text-align: left;
}

/* Efek hover kartu */
.lagu-card:hover {
  transform: translateY(-6px);
  background: rgba(199, 122, 122, 0.25);
}

/* Judul lagu */
.lagu-card h3 {
  color: #a14a4a;
  font-size: 18px;
  margin: 10px 0 5px;
}

/* Penyanyi + potongan lirik */
.lagu-card p {
  font-size: 14px;
  color: #555;
  height: 40px;
  overflow: hidden;
  text-overflow: ellipsis;
}

/* Tombol lihat detail */
.lihat-btn {
  display: inline-block;
  margin-top: 10px;
  background: #a14a4a;
  color: white;
  text-decoration: none;
  padding: 8px 15px;
  border-radius: 8px;
  font-size: 14px;
}

.lihat-btn:hover {
  background: #c77a7a;
}

footer {
  text-align: center;
  padding: 15px 0;
  color: #777;
  font-size: 13px;
  margin-top: auto;
}
  </style>
</head>
<body>

<div class="container">
  <h2>🎵 Cari Lirik Lagu</h2>

  <!-- Form pencarian judul / penyanyi -->
  <form method="get" action="<?php echo site_url('lagu/cari_lirik'); ?>">
    <input type="text" name="keyword" placeholder="Masukkan judul atau penyanyi..." value="<?php echo isset($keyword) ? htmlspecialchars($keyword) : ''; ?>">
    <button type="submit">Cari</button>
  </form>

  <!-- Jika hasil ditemukan -->
  <?php if (isset($hasil) && !empty($hasil)): ?>
    <div class="lagu-list">
      <!-- Loop tampilkan semua hasil pencarian -->
      <?php foreach ($hasil as $lagu): ?>
        <div class="lagu-card">
          <!-- Judul lagu -->
          <h3><?php echo htmlspecialchars($lagu->judul_lagu); ?></h3>
          <!-- Penyanyi dan potongan lirik -->
          <p><strong><?php echo htmlspecialchars($lagu->penyanyi); ?></strong></p>
          <p><?php echo substr(strip_tags($lagu->lirik), 0, 80); ?>...</p>
          <!-- Tombol menuju halaman detail lagu -->
          <a href="<?php echo site_url('lagu/detail/' . $lagu->id_lagu); ?>" class="lihat-btn">Lihat Selengkapnya</a>
        </div>
      <?php endforeach; ?>
    </div>
    <?php else: ?>
      <p style="color: #777">Tidak ada hasil ditemukan.</p>
    <?php endif; ?>
</div>
</body>
</html>
