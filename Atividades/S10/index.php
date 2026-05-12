<?php
include "header.php";
?>

<div class="welcome-card">
  <h2>Bem-vindo(a)!</h2>
    <p class="welcome-text">Use os botões abaixo para ir ao cadastro ou às suas preferências.</p>
  <div class="welcome-actions">
    <a href="login.php" class="button">Cadastro / Login</a>
    <a href="pref.php" class="button button-secondary">Preferências</a>
  </div>
</div>

<style>
.welcome-card {
  max-width: 520px;
  margin: 40px auto;
  padding: 28px 22px;
  background: #ffffff;
  border: 1px solid #dde1e7;
  border-radius: 18px;
  box-shadow: 0 10px 24px rgba(0, 0, 0, 0.06);
}

body.dark-theme .welcome-card {
  background: #1e1e24;
  border-color: #3a3a45;
  box-shadow: 0 10px 24px rgba(0, 0, 0, 0.3);
}

.welcome-card h2 {
  margin-top: 0;
  color: #222;
  font-size: 26px;
}

body.dark-theme .welcome-card h2 {
  color: #f3f4f7;
}

.welcome-text {
  color: #5b5f68;
  line-height: 1.6;
}

body.dark-theme .welcome-text {
  color: #c5c6cc;
}

.welcome-actions {
  display: flex;
  gap: 12px;
  flex-wrap: wrap;
  margin-top: 20px;
}

.button {
  display: inline-block;
  padding: 12px 18px;
  border-radius: 999px;
  text-decoration: none;
  color: #fff;
  background: #4f59ff;
  transition: background 0.25s ease;
}

.button:hover {
  background: #3d49d8;
}

.button-secondary {
  background: #6c757d;
}

.button-secondary:hover {
  background: #5a656f;
}
</style>