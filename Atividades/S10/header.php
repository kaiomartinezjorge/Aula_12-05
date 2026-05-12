<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}
if (empty($_SESSION['username']) && !empty($_COOKIE['usuario'])) {
  $_SESSION['username'] = $_COOKIE['usuario'];
}
$nome = !empty($_SESSION['username']) ? $_SESSION['username'] : 'Convidado';
?>
<div class="header__container">
  <h1>Preferências do usuário</h1>

  <div class="header__right">
    <div class="user__container">
      <a href="login.php"><img src="user.png" alt="Usuário" class="user__photo"></a>
      <p class="user__name"><?= htmlspecialchars(
        $nome
      ) ?></p>
    </div>
  </div>
</div>

<style>
  body {
    margin: 0;
    font-family: Arial, Helvetica, sans-serif;
    background: #f6f7fb;
    color: #1d1d1f;
    transition: background 0.3s ease, color 0.3s ease;
  }

  body.dark-theme {
    background: #121217;
    color: #f3f4f7;
  }

  .header__container {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    position: relative;
    padding: 20px 24px;
    background: #ffffff;
    border: 1px solid #e1e1e1;
    border-radius: 16px;
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.05);
    margin-bottom: 24px;
    transition: background 0.3s ease, border-color 0.3s ease, box-shadow 0.3s ease;
  }

  body.dark-theme .header__container {
    background: #18181f;
    border-color: #2e2e39;
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.25);
  }

  .header__container h1 {
    margin: 0;
    position: absolute;
    left: 50%;
    transform: translateX(-50%);
    font-size: 22px;
    font-weight: 700;
    color: #222;
    text-align: center;
    transition: color 0.3s ease;
  }

  body.dark-theme .header__container h1 {
    color: #f3f4f7;
  }

  .header__right {
    display: flex;
    justify-content: center;
    gap: 18px;
  }

  .user__container {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 6px;
    padding: 8px 12px;
    background: #f8f9fb;
    border-radius: 14px;
    transition: background 0.3s ease;
  }

  body.dark-theme .user__container {
    background: #252532;
  }

  .user__photo {
    width: 44px;
    height: 44px;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid #fff;
  }

  .user__name {
    font-size: 13px;
    margin: 0;
    color: #5a5f66;
    transition: color 0.3s ease;
  }

  body.dark-theme .user__name {
    color: #e5e6eb;
  }
</style>

<script>
  function getCookie(name) {
    const match = document.cookie.match(new RegExp('(^| )' + name + '=([^;]+)'));
    return match ? decodeURIComponent(match[2]) : null;
  }

  const root = document.body;

  function applyTheme(isDark) {
    if (isDark) {
      root.classList.add('dark-theme');
    } else {
      root.classList.remove('dark-theme');
    }
  }

  document.addEventListener('DOMContentLoaded', () => {
    const stored = getCookie('theme-dark-mode');
    const darkMode = stored === '1';
    applyTheme(darkMode);
  });
</script>