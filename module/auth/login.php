
<?php
require_once __DIR__ . '/../../class/Auth.php';

$auth = new Auth();
$pesan = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $user = $auth->login($email, $password);

    if ($user) {
        session_regenerate_id(true);

        $_SESSION['user'] = [
            'id' => $user['id'],
            'nama' => $user['nama'],
            'email' => $user['email'],
            'role' => $user['role']
        ];

        header('Location: /lab10_php_oop/dashboard/index');
        exit;
    } else {
        $pesan = "Email atau password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
</head>
<body>

    <h2>Login Pengguna</h2>

    <p><?= htmlspecialchars($pesan) ?></p>

    <form method="POST" action="/lab10_php_oop/auth/login">
        <label>Email:</label><br>
        <input type="email" name="email" required><br><br>

        <label>Password:</label><br>
        <input type="password" name="password" required><br><br>

        <button type="submit">Login</button>
    </form>

    <p>Belum punya akun?
        <a href="/lab10_php_oop/auth/register">Registrasi di sini</a>
    </p>

</body>
</html>

