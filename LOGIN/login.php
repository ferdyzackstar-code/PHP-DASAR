<?php

// VALIDASI
// cek apakah tombol submit SUDAH di klik atau BELUM?
if(isset($_POST["submit"])){

    // jika SUDAH ==> cek apakah username & passwordnya SAMA atau ENGGAK?
    if( $_POST["username"] == "ferdy" && $_POST["password"] == "ganteng" ){
        
        // jika SAMA ==> redirect ke halaman admin
        header("Location: admin.php");
        exit;
    }
        // jika ENGGAK ==> tampilkan pesan kesalahan
        else {
            $error = true;
        }

}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LOGIN</title>
</head>
<body>

    <h1>Login Admin</h1>
    
    <?php if ( isset($error) ) : ?>
        <p style="font-style: italic; color:red">username / password salah!</p>
    <?php endif; ?>

    <ul>
        <form action="" method="post">
            <li><label for="username">Username: </label>
                <input type="text" name="username" id="username" placeholder="Isi username...">
            </li>
            <li><label for="password">Password: </label>
                <input type="password" name="password" id="password" placeholder="Isi password...">
            </li>
            <li>
                <button type="submit" name="submit">Login</button>
            </li>
        </form>
    </ul>
</body>
</html>