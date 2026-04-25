<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Acesso - Achados & Perdidos</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container">
    <main>
      <div class="card login-form pulse" style="max-width: 450px; margin: 4rem auto;">
        <h1>🌌 ACHADOS & PERDIDOS</h1>
        <p style="text-align:center; color:#888; margin-bottom:2rem;">Sistema completo para gerenciar itens</p>
        
        <!-- Tabs -->
        <div style="display:flex; gap:1rem; margin-bottom:2rem; justify-content:center;">
          <button id="tabLogin" class="btn" onclick="showTab('login')" style="flex:1; padding:10px;">Entrar</button>
          <button id="tabRegister" class="btn-secondary" onclick="showTab('register')" style="flex:1; padding:10px;">Criar Conta</button>
        </div>

        <!-- Login Form -->
        <form id="loginForm">
          <input type="text" name="username" placeholder="Usuário" required>
          <input type="password" name="password" placeholder="Senha" required>
          <button type="submit" class="btn" style="width:100%;">🔐 Entrar</button>
        </form>

        <!-- Register Form -->
        <form id="registerForm" class="hidden">
          <input type="text" name="username" placeholder="Escolha um usuário" required minlength="3">
          <input type="password" name="password" placeholder="Crie uma senha" required minlength="4">
          <input type="password" name="password2" placeholder="Confirme a senha" required minlength="4">
          <button type="submit" class="btn" style="width:100%;">✨ Criar Conta</button>
        </form>

        <p style="text-align:center; margin-top:1.5rem; color:#666; font-size:0.9rem;">
          💡 <strong>Dica:</strong> Use <code>admin</code> / <code>123456</code> para testar
        </p>
        
        <p style="text-align:center; margin-top:1rem; color:#555; font-size:0.85rem;">
          📧 Precisa de ajuda? <a href="mailto:arthurvinicius2814@gmail.com" style="color:var(--primary);">arthurvinicius2814@gmail.com</a>
        </p>
      </div>
    </main>
  </div>

  <script>
    function showTab(tab) {
      const loginForm = document.getElementById('loginForm');
      const registerForm = document.getElementById('registerForm');
      const tabLogin = document.getElementById('tabLogin');
      const tabRegister = document.getElementById('tabRegister');
      
      if (tab === 'login') {
        loginForm.classList.remove('hidden');
        registerForm.classList.add('hidden');
        tabLogin.classList.add('btn');
        tabLogin.classList.remove('btn-secondary');
        tabRegister.classList.add('btn-secondary');
        tabRegister.classList.remove('btn');
      } else {
        loginForm.classList.add('hidden');
        registerForm.classList.remove('hidden');
        tabRegister.classList.add('btn');
        tabRegister.classList.remove('btn-secondary');
        tabLogin.classList.add('btn-secondary');
        tabLogin.classList.remove('btn');
      }
    }

    document.getElementById('loginForm').addEventListener('submit', async (e) => {
      e.preventDefault();
      const formData = new FormData(e.target);
      
      const res = await fetch('api.php?action=login', {
        method: 'POST',
        body: formData
      });
      
      const data = await res.json();
      if (data.success) {
        window.location = 'index.php';
      } else {
        alert(data.error || 'Credenciais inválidas!');
      }
    });

    document.getElementById('registerForm').addEventListener('submit', async (e) => {
      e.preventDefault();
      const formData = new FormData(e.target);
      
      if (formData.get('password') !== formData.get('password2')) {
        alert('As senhas não coincidem!');
        return;
      }
      
      const res = await fetch('api.php?action=register', {
        method: 'POST',
        body: formData
      });
      
      const data = await res.json();
      if (data.success) {
        alert('Conta criada com sucesso! Faça login.');
        showTab('login');
        e.target.reset();
      } else {
        alert(data.error || 'Erro ao criar conta.');
      }
    });

    // Tracking de visita
    (async () => {
      try {
        await fetch('api.php?action=track_visit', {
          method: 'POST',
          headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
          body: new URLSearchParams({
            page: location.pathname + location.search,
            referrer: document.referrer,
            username: ''
          })
        });
      } catch(e) {}
    })();
  </script>
</body>
</html>
