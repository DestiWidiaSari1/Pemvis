<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= ($action == 'tambah') ? 'Tambah Lagu' : 'Edit Lagu' ?> - DWS Music</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap');
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #ececec, #f9f9f9);
            padding-top: 80px;
            padding-bottom: 40px;
        }

        .form-container {
            max-width: 900px;
            width: 90%;
            margin: 0 auto;
            background: white;
            padding: 40px;
            padding-bottom: 40px;
            border-radius: 15px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            margin-top: 40px;
            margin-bottom: 40px;
        }

        h2 {
            text-align: center;
            color: #4A00E0; 
            margin-bottom: 30px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        label {
            display: block;
            margin-bottom: 5px;
            font-weight: 600;
            color: #333;
        }

        input[type="text"],
        input[type="number"],
        textarea,
        input[type="file"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            box-sizing: border-box;
            transition: border-color 0.3s;
        }

        input[type="text"]:focus,
        input[type="number"]:focus,
        textarea:focus {
            border-color: #4A00E0;
            outline: none;
        }

        textarea {
            height: 150px;
            resize: vertical;
        }

        .form-container img {
            display: block;
            border: 1px solid #eee;
            border-radius: 5px;
            object-fit: cover;
        }

        .form-container small {
            display: block;
            margin-top: 5px;
        }

        button[type="submit"] {
            background: #4A00E0;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            width: 100%;
            font-size: 16px;
            margin-top: 20px;
            transition: background 0.3s;
        }

        button[type="submit"]:hover {
            background: #3a00b0;
        }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 20px;
            text-decoration: none;
            color: #4A00E0;
            font-weight: 600;
        }

        .back-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="form-container">
    <h2><?= ($action == 'tambah') ? 'Tambah Lagu Baru' : 'Edit Lagu' ?></h2>

    <?php 
        $url_form = ($action == 'tambah') ? site_url('lagu/simpan') : site_url('lagu/update/'.$lagu->id_lagu);
    ?>

    <?= form_open_multipart($url_form); ?>
    
        <div class="form-group">
            <label>Judul Lagu</label>
            <input type="text" name="judul_lagu" value="<?= isset($lagu) ? $lagu->judul_lagu : '' ?>" required>
        </div>

        <div class="form-group">
            <label>Penyanyi</label>
            <input type="text" name="penyanyi" value="<?= isset($lagu) ? $lagu->penyanyi : '' ?>" required>
        </div>

        <div class="form-group">
            <label>Album</label>
            <input type="text" name="album" value="<?= isset($lagu) ? $lagu->album : '' ?>" required>
        </div>

        <div class="form-group">
            <label>Tahun Rilis</label>
            <input type="number" name="tahun_rilis" value="<?= isset($lagu) ? $lagu->tahun_rilis : '' ?>" required>
        </div>

        <div class="form-group">
            <label>Foto Album</label>
            <?php if(isset($lagu) && $lagu->foto_album): ?>
                <div style="margin-bottom:5px;">
                    <img src="<?= base_url('assets/album/'.$lagu->foto_album) ?>" width="100">
                    <p style="font-size:12px; margin:0;">Gambar saat ini</p>
                </div>
            <?php endif; ?>
            <input type="file" name="foto_album">
            <small style="color:red;">*Biarkan kosong jika tidak ingin mengganti gambar (saat edit)</small>
        </div>

        <div class="form-group">
            <label>Lirik Lagu</label>
            <textarea name="lirik" required><?= isset($lagu) ? $lagu->lirik : '' ?></textarea>
        </div>

        <button type="submit">Simpan Data</button>

    <?= form_close(); ?>

    <a href="<?= site_url('lagu') ?>" class="back-link">Kembali ke Daftar Lagu</a>
</div>

</body>
</html>