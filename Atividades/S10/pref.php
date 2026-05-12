<?php
$mensagem = '';
$tempoCookie = time() + 604800;

$modoEscuro = false;
$notificacoes = false;
$sons = false;
$vibracao = false;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $modoEscuro = isset($_POST['modoescuro']);
  $notificacoes = isset($_POST['notificacoes']);
  $sons = isset($_POST['sons']);
  $vibracao = isset($_POST['vibracao']);

  setcookie('modoescuro', $modoEscuro ? '1' : '0', $tempoCookie, '/');
  setcookie('notificacoes', $notificacoes ? '1' : '0', $tempoCookie, '/');
  setcookie('sons', $sons ? '1' : '0', $tempoCookie, '/');
  setcookie('vibracao', $vibracao ? '1' : '0', $tempoCookie, '/');
  setcookie('theme-dark-mode', $modoEscuro ? '1' : '0', $tempoCookie, '/');

  $mensagem = 'Preferências salvas com sucesso.';
} else {
  if (isset($_COOKIE['modoescuro']) && $_COOKIE['modoescuro'] == '1') {
    $modoEscuro = true;
  }

  if (isset($_COOKIE['notificacoes']) && $_COOKIE['notificacoes'] == '1') {
    $notificacoes = true;
  }

  if (isset($_COOKIE['sons']) && $_COOKIE['sons'] == '1') {
    $sons = true;
  }

  if (isset($_COOKIE['vibracao']) && $_COOKIE['vibracao'] == '1') {
    $vibracao = true;
  }
}

include "header.php";
?>

<div class="boxpref">
  <h2>Suas preferências</h2>

  <?php if ($mensagem != '') { ?>
    <div class="message"><?= htmlspecialchars($mensagem) ?></div>
  <?php } ?>

  <form method="post" action="pref.php">
    <div class="pref__group">
      <label class="pref__label">
        <input type="checkbox" name="modoescuro" <?= $modoEscuro ? 'checked' : '' ?>>
        <span>Modo Escuro</span>
      </label>
    </div>

    <div class="pref__group">
      <label class="pref__label">
        <input type="checkbox" name="notificacoes" <?= $notificacoes ? 'checked' : '' ?>>
        <span>Notificações</span>
      </label>
    </div>

    <div class="pref__group">
      <label class="pref__label">
        <input type="checkbox" name="sons" <?= $sons ? 'checked' : '' ?>>
        <span>Sons</span>
      </label>
    </div>

    <div class="pref__group">
      <label class="pref__label">
        <input type="checkbox" name="vibracao" <?= $vibracao ? 'checked' : '' ?>>
        <span>Vibrações</span>
      </label>
    </div>

    <button type="submit" class="save-button">Salvar Preferências</button>
  </form>

  <div class="page-links">
    <a href="index.php">Voltar à página inicial</a>
  </div>
</div>

<style>
.boxpref {
  background: #f5f5f5;
  border: 1px solid #ddd;
  border-radius: 12px;
  padding: 22px;
  margin: 20px;
  max-width: 460px;
  box-shadow: 0 6px 18px rgba(0, 0, 0, 0.08);
}

body.dark-theme .boxpref {
  background: #1e1e24;
  border-color: #3a3a45;
  box-shadow: 0 6px 18px rgba(0, 0, 0, 0.3);
}

.boxpref h2 {
  margin-top: 0;
  margin-bottom: 14px;
  color: #222;
  font-size: 20px;
}

body.dark-theme .boxpref h2 {
  color: #f3f4f7;
}

.message {
  background: #e7f7e7;
  border: 1px solid #c8e8c5;
  color: #27562a;
  padding: 12px 14px;
  border-radius: 10px;
  margin-bottom: 18px;
}

.pref__group {
  margin-bottom: 10px;
}

.pref__label {
  display: flex;
  align-items: center;
  gap: 8px;
}

.pref__label span {
  color: #333;
  font-size: 14px;
}

body.dark-theme .pref__label span {
  color: #c5c6cc;
}

.save-button {
  border: none;
  border-radius: 999px;
  padding: 12px 18px;
  background: #4f59ff;
  color: #fff;
  cursor: pointer;
  font-size: 14px;
  margin-top: 18px;
}

.save-button:hover {
  background: #3d49d8;
}

.page-links {
  margin-top: 18px;
}

.page-links a {
  color: #4f59ff;
  text-decoration: none;
}

.page-links a:hover {
  text-decoration: underline;
}
</style>
