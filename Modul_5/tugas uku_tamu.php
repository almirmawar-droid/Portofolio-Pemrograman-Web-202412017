<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Buku Tamu Digital STITEK Bontang</title>

    <style>
        body{
            font-family: Arial, Helvetica, sans-serif;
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
            color:#0d6efd;
        }

        label{
            font-weight:bold;
            display:block;
            margin-top:15px;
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

        button{
            margin-top:20px;
            width:100%;
            padding:12px;
            background:#0d6efd;
            color:white;
            border:none;
            border-radius:5px;
            font-size:16px;
            cursor:pointer;
        }

        button:hover{
            background:#0b5ed7;
        }

        .error{
            background:#f8d7da;
            color:#842029;
            padding:15px;
            border-radius:5px;
            margin-top:20px;
        }

        .success{
            background:#d1e7dd;
            color:#0f5132;
            padding:15px;
            border-radius:5px;
            margin-top:20px;
        }

        .hasil{
            margin-top:20px;
            padding:20px;
            border:1px solid #ddd;
            border-radius:5px;
            background:#fafafa;
        }

        .hasil p{
            margin:10px 0;
        }
    </style>

</head>
<body>

<div class="container">

<h1>Buku Tamu Digital STITEK Bontang</h1>

<?php

$nama = "";
$email = "";
$pesan = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $nama = htmlspecialchars(trim($_POST["nama"]));
    $email = htmlspecialchars(trim($_POST["email"]));
    $pesan = htmlspecialchars(trim($_POST["pesan"]));

    if(empty($nama) || empty($email) || empty($pesan)){
        echo "<div class='error'>
                <strong>Error!</strong><br>
                Semua kolom wajib diisi.
              </div>";
    }else{

        echo "<div class='success'>
                <strong>Pesan berhasil dikirim!</strong>
              </div>";

        echo "<div class='hasil'>
                <h3>Data Buku Tamu</h3>

                <p><strong>Nama Lengkap :</strong> $nama</p>

                <p><strong>Alamat Email :</strong> $email</p>

                <p><strong>Pesan / Komentar :</strong><br>$pesan</p>

              </div>";
    }
}

?>

<form action="" method="POST">

<label>Nama Lengkap</label>
<input type="text" name="nama" value="<?php echo $nama; ?>">

<label>Alamat Email</label>
<input type="email" name="email" value="<?php echo $email; ?>">

<label>Pesan / Komentar</label>
<textarea name="pesan"><?php echo $pesan; ?></textarea>

<button type="submit">Kirim Pesan</button>

</form>

</div>

</body>
</html>