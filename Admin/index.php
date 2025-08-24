<?php
session_start();
?>
<html>
    <head>
        <style>
            html, body {height: 100%;}
            body {display: flex;
                flex-direction: column;
                justify-content: center;
                align-items: center;}

            form {width: 200px;
                height: 200px;
                border: 1px solid rgb(128, 128, 128);
                padding: 1rem;}

            label {display: block;
                    margin: 10px;}
        </style>
    </head>

    <body>

<?php
// cek jika ada pesan di session
if (isset($_SESSION["pesan"])){
    // tampilkan pesan di session
    echo "<mark>$_SESSION[pesan]</mark>";
    // hapus pesan dari session
    unset($_SESSION["pesan"]);
}
?>

        <form action="proses-login.php" method="post">
        <label>Username</label>
        <input type="text" name="username" required>
        <label>Password</label>
        <input type="text" name="password" required>
        <label>
            <input type="checkbox" name="remember" value="1"> Remember Me
        </label>
            <input type="Submit" value="login">
        </form>
    </body>
</html>