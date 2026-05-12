<?php
$mensagem = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $nome_usuario = trim($_POST['name'] ?? '');
  if ($nome_usuario !== '') {
    $_SESSION['username'] = $nome_usuario;
    setcookie('usuario', $nome_usuario, time() + 604800, '/');
    $mensagem = "Olá, $nome_usuario! Você está cadastrado e será lembrado.";
  } else {
    $mensagem = 'Por favor, digite um nome para continuar.';
  }
}
include "header.php";
?>

<div class="card-page">
  <h2>Cadastro / Login</h2>
  <p class="page-text">Digite seu nome para salvar na sessão e em cookie. Assim você será reconhecido em outras páginas.</p>
  <?php if ($mensagem): ?>
    <div class="message"><?= htmlspecialchars($mensagem) ?></div>
  <?php endif; ?>
  <form method="post" action="login.php" class="login-form">
    <label for="name">Nome de usuário</label>
    <input type="text" id="name" name="name" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" placeholder="Seu nome">
    <button type="submit">Salvar</button>
  </form>
  <div class="page-links">
    <a href="index.php">Voltar à página inicial</a>
    <a href="pref.php">Ir para preferências</a>
  </div>
</div>

<style>
.card-page {
  max-width: 520px;
  margin: 30px auto;
  padding: 26px 22px;
  background: #ffffff;
  border: 1px solid #dde1e7;
  border-radius: 16px;
  box-shadow: 0 10px 20px rgba(0, 0, 0, 0.05);
}

body.dark-theme .card-page {
  background: #1e1e24;
  border-color: #3a3a45;
  box-shadow: 0 10px 20px rgba(0, 0, 0, 0.3);
}

.card-page h2 {
  margin-top: 0;
  color: #222;
}

body.dark-theme .card-page h2 {
  color: #f3f4f7;
}

.page-text {
  color: #5b5f68;
  margin-bottom: 18px;
}

body.dark-theme .page-text {
  color: #c5c6cc;
}

.message {
  background: #e4f0ff;
  border: 1px solid #c5dcff;
  color: #2b4f8a;
  padding: 12px 14px;
  border-radius: 10px;
  margin-bottom: 16px;
}

.login-form label {
  font-size: 14px;
  color: #3d4451;
}

body.dark-theme .login-form label {
  color: #c5c6cc;
}

.login-form input {
  width: 100%;
  padding: 12px 14px;
  border: 1px solid #ccd1da;
  border-radius: 12px;
  font-size: 15px;
}

body.dark-theme .login-form input {
  background: #2a2a32;
  border-color: #4a4a55;
  color: #f3f4f7;
}

.page-links a {
  color: #4f59ff;
  text-decoration: none;
}

.page-links a:hover {
  text-decoration: underline;
}
</style>