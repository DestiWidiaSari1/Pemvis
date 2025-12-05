<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Detail Lagu - <?= $lagu->judul_lagu ?></title>
<style>
  body {
    font-family: Arial, sans-serif;
    background: #fffafc;
    color: #333;
    margin: 0;
    padding: 0;
  }

  .container {
    max-width: 800px; /* biar nggak full */
    margin: 80px auto;
    padding: 30px;
    background: #ffffff;
    border-radius: 16px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    text-align: center;
  }

  h2 {
    color: #a14a4a;
    font-size: 28px;
    margin-bottom: 5px;
  }

  h4 {
    color: #777;
    font-weight: normal;
    margin-top: 0;
  }

  .lyrics {
    text-align: center;
    background: #fdeaea;
    padding: 30px;
    border-radius: 12px;
    margin: 40px auto 10px auto;
    width: 40%; 
    white-space: pre-line;
    line-height: 1.0;
    box-shadow: inset 0 1px 3px rgba(0,0,0,0.05);
  }

  a.back-btn {
    display: inline-block;
    margin-top: 25px;
    margin-bottom: 20px;
    padding: 10px 18px;
    background: #a14a4a;
    color: white;
    border-radius: 8px;
    text-decoration: none;
    font-weight: bold;
    transition: 0.3s;
  }

  a.back-btn:hover {
    background: #d37c7c;
  }

  .tombol-wrapper {
    text-align: center;
    margin-top: 10px;
    margin-bottom: 20px;
  }

</style>
</head>

<div class="container">
  <h2><?= $lagu->judul_lagu; ?></h2>
  <h4><?= $lagu->penyanyi; ?></h4>

  <div class="lyrics">
    <?= nl2br($lagu->lirik); ?>
  </div>

  <div class="tombol-wrapper">
  <a href="<?= site_url('lagu'); ?>" class="back-btn">← Kembali</a>
</div>
