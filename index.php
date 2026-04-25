<final!DOCTYPE html>
<html lang="pt-br">
 <head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard - Achados & Perdidos</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header>
    <nav>
      <a href="index.php">📊 Dashboard</a>
      <a href="report.php">➕ Reportar Item</a>
      <a href="achados_e_perdidos_visitors.php">👥 Visitantes</a>
      <a href="#" onclick="logout()">🚪 Sair (<span id="navUser">...</span>)</a>
    </nav>
  </header>

  <div class="container">
    <main>
      <div class="card">
        <h1>🌌 ACHADOS & PERDIDOS</h1>
        <p style="text-align:center; color:#888; margin-bottom:2rem;">Visualize e gerencie todos os itens</p>

        <!-- Stats -->
        <div class="stats-grid" style="margin-bottom:2rem;">
          <div class="stat-box">
            <div class="stat-number" id="statTotal">0</div>
            <div class="stat-label">Total</div>
          </div>
          <div class="stat-box">
            <div class="stat-number" id="statLost">0</div>
            <div class="stat-label">Perdidos</div>
          </div>
          <div class="stat-box">
            <div class="stat-number" id="statFound">0</div>
            <div class="stat-label">Encontrados</div>
          </div>
          <div class="stat-box">
            <div class="stat-number" id="statResolved">0</div>
            <div class="stat-label">Resolvidos</div>
          </div>
          <div class="stat-box" style="cursor:pointer;" onclick="window.location='achados_e_perdidos_visitors.php'">
            <div class="stat-number" id="statVisits">...</div>
            <div class="stat-label">Visitas Hoje</div>
          </div>
        </div>
        
        <div class="filters">
          <input type="text" id="search" placeholder="🔍 Pesquisar item...">
          <select id="typeFilter">
            <option value="">Todos os tipos</option>
            <option value="lost">📦 Perdidos</option>
            <option value="found">✅ Encontrados</option>
          </select>
          <select id="statusFilter">
            <option value="">Todos os status</option>
            <option value="active">⏳ Em aberto</option>
            <option value="resolved">✅ Resolvidos</option>
          </select>
        </div>

        <div id="itemsList">Carregando itens...</div>
      </div>
    </main>
  </div>

  <footer style="text-align:center; padding:3rem 1rem; color:#555; border-top:1px solid rgba(120,119,198,0.2); margin-top:3rem;">
    <p>🌌 Sistema Achados & Perdidos - Completo</p>
    <p>📧 Suporte: <a href="mailto:arthurvinicius2814@gmail.com" style="color:var(--primary);">arthurvinicius2814@gmail.com</a></p>
  </footer>

  <script src="app.js"></script>
  <script>
    async function logout() {
      await fetch('api.php?action=logout');
      window.location = 'login.php';
    }
    
    // Mostrar usuário logado
    fetch('api.php?action=check')
      .then(r => r.json())
      .then(d => {
        if (d.username) document.getElementById('navUser').textContent = d.username;
      })
      .catch(() => {});

    // Tracking de visita
    (async () => {
      try {
        const auth = await fetch('api.php?action=check').then(r => r.json());
        await fetch('api.php?action=track_visit', {
          method: 'POST',
          headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
          body: new URLSearchParams({
            page: location.pathname + location.search,
            referrer: document.referrer,
            username: auth.username || ''
          })
        });
      } catch(e) {}
    })();

    // Estatísticas de visitas
    (async () => {
      try {
        const stats = await fetch('api.php?action=visit_stats').then(r => r.json());
        document.getElementById('statVisits').textContent = stats.today ?? '...';
      } catch(e) {}
    })();
  </script>
</body>
</html>
