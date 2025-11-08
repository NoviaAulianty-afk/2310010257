<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Data Program Studi</title>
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

        a {
            display: inline-block;
            padding: 8px 15px;
            background: linear-gradient(90deg, #6366f1, #8b5cf6);
            color: white;
            text-decoration: none;
            border-radius: 6px;
            transition: 0.3s;
        }

        a:hover {
            opacity: 0.85;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            border-radius: 8px;
            overflow: hidden;
        }

        th, td {
            padding: 12px 15px;
            text-align: left;
        }

        thead {
            background: linear-gradient(90deg, #4f46e5, #7c3aed);
            color: white;
        }

        tbody tr:nth-child(even) {
            background-color: #f3f4f6;
        }

        tbody tr:hover {
            background-color: #e0e7ff;
        }

        td a {
            margin-right: 10px;
            color: #3730a3;
            font-weight: bold;
        }

        td a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>
    <h1>Data Program Studi</h1>
    <a href="<?php echo site_url('prodi/tambah'); ?>">Tambah Data</a><br><br>

    <table border="2">
        <thead>
            <tr>
                <th>NO</th>
                <th>Kode Prodi</th>
                <th>Nama Prodi</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            foreach($prodi as $row){ ?>
            <tr>
                <td><?php echo $no++; ?></td>
                <td><?php echo $row->kode_prodi; ?></td>
                <td><?php echo $row->nama_prodi; ?></td>
                <td>
                    <a href="<?php echo site_url('prodi/edit/'.$row->id_prodi); ?>">Edit</a> |
                    <a href="<?php echo site_url('prodi/hapus/'.$row->id_prodi); ?>" onclick="return confirm('Yakin mau hapus data ini?')">Hapus</a>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</body>
</html>
