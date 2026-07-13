<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Buku Tamu Digital STITEK Bontang</title>

    <style>
        body{
            font-family: Arial, sans-serif;
            background:#f4f4f4;
            margin:0;
            padding:0;
        }

        .container{
            width:600px;
            margin:40px auto;
            background:white;
            padding:25px;
            border-radius:10px;
            box-shadow:0 0 10px rgba(0,0,0,0.2);
        }

        h1{
            text-align:center;
            color:#0066cc;
        }

        label{
            display:block;
            margin-top:15px;
            font-weight:bold;
        }

        input[type=text],
        input[type=email],
        textarea{
            width:100%;
            padding:10px;
            margin-top:5px;
            border:1px solid #ccc;
            border-radius:5px;
            box-sizing:border-box;
        }

        textarea{
            resize:vertical;
            height:120px;
        }

        input[type=submit]{
            margin-top:20px;
            width:100%;
            padding:12px;
            background:#0066cc;
            color:white;
            border:none;
            border-radius:5px;
            font-size:16px;
            cursor:pointer;
        }

        input[type=submit]:hover{
            background:#004c99;
        }

        .error{
            margin-top:20px;
            padding:15px;
            background:#ffdddd;
            color:#cc0000;
            border-left:5px solid red;
            border-radius:5px;
        }

        .success{
            margin-top:20px;
            padding:15px;
            background:#ddffdd;
            border-left:5px solid green;
            border-radius:5px;
        }

        .hasil{
            margin-top:10px;
            line-height:1.8;
        }
    </style>
</head>

<body>

<div class="container">

<h1>Buku Tamu Digital STITEK Bontang</h1>

<form method="post" action="">
    <label>Nama Lengkap</label>
    <input type="text" name="nama">

    <label>Alamat Email</label>
    <input type="email" name="email">

    <label>Pesan / Komentar</label>
    <textarea name="pesan"></textarea>

    <input type="submit" value="Kirim Pesan">
</form>

<?php

if($_SERVER["REQUEST_METHOD"]=="POST"){

    $nama = trim($_POST["nama"]);
    $email = trim($_POST["email"]);
    $pesan = trim($_POST["pesan"]);

    if(empty($nama) || empty($email) || empty($pesan)){
        echo "<div class='error'>";
        echo "<b>Error!</b> Semua kolom harus diisi.";
        echo "</div>";
    }else{

        $nama = htmlspecialchars($nama);
        $email = htmlspecialchars($email);
        $pesan = htmlspecialchars($pesan);

        echo "<div class='success'>";
        echo "<h3>Pesan berhasil dikirim!</h3>";

        echo "<div class='hasil'>";
        echo "<strong>Nama Lengkap :</strong> $nama <br>";
        echo "<strong>Alamat Email :</strong> $email <br>";
        echo "<strong>Pesan / Komentar :</strong><br>";
        echo "$pesan";
        echo "</div>";

        echo "</div>";
    }
}

?>

</div>

</body>
</html>