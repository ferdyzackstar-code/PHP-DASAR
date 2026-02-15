<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WELCOME</title>
</head>
<body>
    <?php if(isset($_POST["submit"])) : ?>
        <h1>Selamat Datang, <?= $_POST["nama"] . "!"; ?></h1>
    <?php endif; ?>

    <a href="index.php">Kembali!</a>
</body>
</html>