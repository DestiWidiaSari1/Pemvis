<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Hubungi Kami - DWS MUSIC</title>
  <style>
    body {
        margin: 0;
        font-family: Arial, Helvetica, sans-serif;
        background: linear-gradient(135deg, #ececec, #f9f9f9);
        color: #222;
        min-height: 100vh;       /* penuh tinggi layar */
        box-sizing: border-box;
    }

    .content-wrapper {
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: calc(100- 180vh); /* 180px kira-kira tinggi header+footer */
    }

    .container {
    width: 90%;              /* bukan 100%, biar agak masuk dari pinggir */
    max-width: 700px;        /* biar gak terlalu kecil juga */
    margin: 60px auto;
    background: rgba(255, 255, 255, 0.95);
    border-radius: 20px;
    box-shadow: 0 6px 20px rgba(0,0,0,0.08);
    padding: 40px;
    text-align: center;
    backdrop-filter: blur(6px);
}

    /* Tambahkan bagian ini */
    form {
        display: flex;
        flex-direction: column;
        align-items: center;   /* <-- biar input di tengah */
        gap: 14px;
        margin-top: 25px;
    }

    form input,
    form textarea,
    form button {
        width: 80%;            /* <-- biar lebih kecil dari container */
        max-width: 500px;      /* batas maksimal biar tetap rapi */
    }


    h2 {
      font-size: 28px;
      font-weight: 700;
      letter-spacing: 0.5px;
      background: linear-gradient(90deg, #a14a4a, #d37c7c, #ffb6b9);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      margin-bottom: 25px;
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
      height: 3px;
      background: linear-gradient(90deg, #ff6b6b, #c77a7a, #ffb6b9);
      border-radius: 4px;
      animation: moveLine 3s infinite linear;
    }

    @keyframes moveLine {
      0% { width: 40%; opacity: 0.8; }
      50% { width: 65%; opacity: 1; }
      100% { width: 40%; opacity: 0.8; }
    }

    form {
      display: flex;
      flex-direction: column;
      gap: 14px;
      margin-top: 25px;
    }

    input, textarea {
      padding: 12px 14px;
      border-radius: 10px;
      border: 1px solid #ddd;
      font-size: 15px;
      transition: all 0.3s ease;
      box-shadow: inset 0 2px 4px rgba(0,0,0,0.05);
    }

    input:focus, textarea:focus {
      border-color: #d37c7c;
      outline: none;
      box-shadow: 0 0 6px rgba(211,124,124,0.4);
    }

    button {
      background: linear-gradient(90deg, #a14a4a, #d37c7c, #ffb6b9);
      color: white;
      border: none;
      padding: 12px;
      border-radius: 10px;
      font-size: 16px;
      font-weight: bold;
      cursor: pointer;
      transition: transform 0.25s ease, box-shadow 0.25s ease;
    }

    button:hover {
      transform: translateY(-3px);
      box-shadow: 0 6px 12px rgba(211,124,124,0.4);
    }

    .info {
        margin: 25px auto 0 auto;     /* biar tetap di tengah */
        background: rgba(199, 122, 122, 0.15);
        border-radius: 12px;
        padding: 15px;
        font-size: 14px;
        color: #333;
        text-align: left;
        width: 80%;                   /* sama seperti input form */
        max-width: 500px;             /* biar sejajar pas */
        line-height: 1.8;
    }

    .info p {
        margin: 6px 0;
    }

    .info b {
      color: #a14a4a;
    }

    footer {
      margin-top: 25px;
      color: #777;
      font-size: 13px;
      text-align: center;
    }

    @media (max-width: 768px) {
      .container {
        padding: 30px;
        max-width: 90%;
      }
    }
  </style>
</head>
<body>

<div class="content-wrapper">
  <div class="container">
    <h2>Hubungi Kami</h2>
    <form action="#" method="post">
      <input type="text" name="nama" placeholder="Nama Lengkap" required>
      <input type="email" name="email" placeholder="Alamat Email" required>
      <textarea name="pesan" rows="5" placeholder="Tulis pesan Anda..." required></textarea>
      <button type="submit">Kirim Pesan</button>
    </form>

    <div class="info">
      <p><b>Alamat:</b> Jl. Melodi Indah No. 45, Bandung</p>
      <p><b>Email:</b> dws.music@gmail.com</p>
      <p><b>Telepon:</b> +62 812-3456-7890</p>
    </div>
  </div>
</div>
