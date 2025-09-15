<?php
session_start();
require_once __DIR__ . '/../database.php';
require_once __DIR__ . '/../lib/mailer.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';

    if ($password !== $confirm) {
        $error = "Parolele nu coincid!";
    } else {
        // verifică email unic
        $checkSql  = "SELECT id FROM users WHERE email = $1 LIMIT 1";
        $checkRes  = pg_query_params($dbconn, $checkSql, [$email]);

        if ($checkRes && pg_num_rows($checkRes) > 0) {
            $error = "Deja există un cont cu acest email!";
        } else {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $emailToken     = bin2hex(random_bytes(16));

            $insertSql  = "INSERT INTO users (username, email, password, email_token)
                           VALUES ($1, $2, $3, $4)";
            $insertRes  = pg_query_params($dbconn, $insertSql, [$username, $email, $hashedPassword, $emailToken]);

            if ($insertRes) {
                // construim URL-ul către verify_email.php (ține cont dacă proiectul e în /smart_home)
                $base = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http')
                        . '://' . $_SERVER['HTTP_HOST'];
                // ajustează linia de mai jos dacă proiectul NU e în subfolder:
            $verifyUrl = $base . '/logare/verify_email.php?token=' . urlencode($emailToken);

                // trimite e-mail prin Mailpit
                $html = "<p>Salut, <b>" . htmlspecialchars($username) . "</b>!</p>
                         <p>Te rugăm să confirmi adresa de e-mail apăsând linkul:</p>
                         <p><a href='{$verifyUrl}'>{$verifyUrl}</a></p>";

                list($ok, $err) = send_email($email, $username, 'Confirmă adresa ta', $html);

                if ($ok) {
                    $success = "Înregistrare reușită! Verifică e-mailul (deschide Mailpit: http://localhost:8025) pentru linkul de confirmare.";
                } else {
                    // fallback util în dev: afișează linkul dacă e-mailul a eșuat
                    $success = "Cont creat, dar trimiterea e-mailului a eșuat: " . htmlspecialchars($err)
                             . "<br>Link de verificare (dev): <a href='verify_email.php?token={$emailToken}'>Confirmă</a>";
                }
            } else {
                $error = "Eroare la înregistrare: " . htmlspecialchars(pg_last_error($dbconn));
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ro">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register</title>
  <link rel="stylesheet" href="../css/login-register.css">
  <script src="https://cdn.jsdelivr.net/particles.js/2.0.0/particles.min.js"></script>
</head>
<body>
  <div id="particles-js"></div>
  <div class="auth-container">
    <div class="auth-overlay"></div>
    <div class="auth-card">
      <h2>Create an account</h2>
      <?php if (!empty($error)): ?>
        <p style="color: red;"><?php echo $error; ?></p>
      <?php endif; ?>
      <?php if (!empty($success)): ?>
        <p style="color: green;"><?php echo $success; ?></p>
      <?php else: ?>
      <form method="POST" action="">
        <input type="text" name="username" placeholder="Enter your username" required>
        <input type="email" name="email" placeholder="Enter your email" required>
        <input type="password" name="password" placeholder="Enter your password" required>
        <input type="password" name="confirm_password" placeholder="Confirm your password" required>
        <button type="submit">Register</button>
      </form>
      <div class="login-link">
        Already have an account? <a href="login.php">Log In</a>
      </div>
      <?php endif; ?>
    </div>
  </div>
  <script src="../js/particle-init.js"></script>
</body>
</html>
