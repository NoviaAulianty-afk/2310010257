<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Mahasiswa Oleh Novia Aulianty dan 2310010257</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #f0f4f8, #dbeafe);
            margin: 0;
            padding: 20px;
        }

        h1 {
            text-align: center;
            color: #1e40af;
            margin-bottom: 30px;
        }

        form {
            max-width: 500px;
            margin: 0 auto;
            background: white;
            padding: 25px 30px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #1e3a8a;
        }

        input[type="text"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 16px;
        }

        input[type="submit"] {
            background: linear-gradient(90deg, #6366f1, #8b5cf6);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
            transition: 0.3s;
        }

        input[type="submit"]:hover {
            opacity: 0.85;
        }
    </style>
</head>

<body>
    <h1>Form Edit Mahasiswa</h1>
    <form action="<?php echo site_url('mahasiswa/perbaharui')?>" method="post">
        <input type="hidden" name="id_mahasiswa" value="<?php echo $mahasiswa->id_mahasiswa ?>">
        <label for="nim">NIM</label>
        <input type="text" name="nim" value="<?php echo $mahasiswa->NIM?>" required><br>
        <label for="nama">Nama Mahasiswa</label>
        <input type="text" name="nama mhs" value="<?php echo $mahasiswa->nama?>" required><br>
        <label for="id_prodi">Program Studi</label>
        <select name="id_prodi" id="id_prodi" required>
            <option value="">--Pilih Program Studi--</option>
            <?php foreach($prodi as $p): ?>
                <option value="<?= $p->id_prodi ?>" <?= ($p->id_prodi == $mahasiswa->id_prodi) ? 'selected' : '' ?>><?= $p->nama_prodi ?></option>
            <?php endforeach; ?>
        </select><br><br>
        <input type="submit" value="Perbarui">
    </form>
</body>
</html>
