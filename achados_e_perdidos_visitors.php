<?php
session_start();
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
  header('Location: login.php');
  exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Visitantes - Achados & Perdidos</title>
  <link rel="stylesheet" href="style.css">
  <style>
    .visitor-table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 1rem;
    }
    .visitor-table th,
    .visitor-table td {
      padding: 12px;
      text-align: left;
      border-bottom: 1px solid rgba(120,119,198,0.3);
      font-size: 0.9rem;
    }
    .visitor-table th {
      font-family: 'Orbitron', monospace;
      color: var(--primary);
      text-transform: uppercase;
      font-size: 0.8rem;
      letter-spacing: 1px;
    }
    .visitor-table tr:hover {
      background: rgba(120,119,198,0.1);
    }
    .visitor-table td {
      color: #ccc;
    }
    .page-badge {
      background: rgba(0,255,255,0.15);
      color: var(--primary);
      padding: 4px 10px;
      border-radius: 50px;
      font-size: 0.75rem;
      font-weight: 700;
      border: 1px solid var(--primary);
    }
    .user-badge {
      background: rgba(255,0,255,0.15);
      color: var(--secondary);
      padding: 4px 10px;
      border-radius: 50px;
      font-size: 0.75rem;
      font-weight: 700;
      border: 1px solid var(--secondary);
    }
    .ip-badge {
      background: rgba(120,119,198,0.15);
      color: #aaa;
      padding: 4px 10px;
      border-radius: 50px;
      font-size: 0.75rem;
      font-weight: 700;
      border: 1px solid rgba(120,119,198,0.5);
    }
    .empty-msg {
      text-align: center;
      padding: 3rem;
      color: #666;
    }
  </style>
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
        <h1>👥 RASTREAMENTO DE VISITANTES</h1>
        <p style="text-align:center; color:#888; margin-bottom:2rem;">Veja quem acessou o site</p>

        <!-- Stats -->
        <div class="stats-grid" style="margin-bottom:2rem;">
          <div class="stat-box">
            <div class="stat-number" id="statTotal">...</div>
            <div class="stat-label">Total de Visitas</div>
          </div>
          <div class="stat-box">
            <div class="stat-number" id="statToday">...</div>
            <div class="stat-label">Visitas Hoje</div>
          </div>
          <div class="stat-box">
            <div class="stat-number" id="statUnique">...</div>
            <div class="stat-label">IPs Únicos</div>
          </div>
        </div>

        <div id="visitorsContainer">
          <p class="empty-msg">Carregando dados...</p>
        </div>
      </div>
    </main>
  </div>

  <footer style="text-align:center; padding:3rem 1rem; color:#555; border-top:1px solid rgba(120,119,198,0.2); margin-top:3rem;">
    <p>🌌 Sistema Achados & Perdidos - Completo</p>
    <p>📧 Suporte: <a href="mailto:arthurvinicius2814@gmail.com" style="color:var(--primary);">arthurvinicius2814@gmail.com</a></p>
  </footer>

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

    async function loadVisitors() {
      try {
        const [visitsRes, statsRes] = await Promise.all([
          fetch('api.php?action=list_visits&limit=200'),
          fetch('api.php?action=visit_stats')
        ]);

        const visits = await visitsRes.json();
        const stats = await statsRes.json();

        document.getElementById('statTotal').textContent = stats.total ?? 0;
        document.getElementById('statToday').textContent = stats.today ?? 0;
        document.getElementById('statUnique').textContent = stats.unique_ips ?? 0;

        const container = document.getElementById('visitorsContainer');

        if (!Array.isArray(visits) || visits.length === 0) {
          container.innerHTML = '<div class="empty-msg"><div style="font-size:3rem;margin-bottom:1rem;">📭</div><h3>Nenhuma visita registrada ainda</h3><p>As visitas aparecerão aqui automaticamente.</p></div>';
          return;
        }

        const rows = visits.map(v => {
          const date = new Date(v.visited_at).toLocaleString('pt-BR');
          const page = v.page || '/';
          const ip = v.ip || 'desconhecido';
          const ua = (v.user_agent || '').split(' ')[0] || '-';
          const user = v.username || 'Anônimo';
          const ref = v.referrer ? `<a href="${v.referrer}" target="_blank" style="color:var(--primary);font-size:0.8rem;">🔗 Origem</a>` : '-';

          return `
            <tr>
              <td><span class="ip-badge">${ip}</span></td>
              <td><span class="user-badge">${user}</span></td>
              <td><span class="page-badge">${page}</span></td>
              <td>${ua}</td>
              <td>${ref}</td>
              <td style="white-space:nowrap;">${date}</td>
            </tr>
          `;
        }).join('');

        container.innerHTML = `
          <table class="visitor-table">
            <thead>
              <tr>
                <th>IP</th>
                <th>Usuário</th>
                <th>Página</th>
                <th>Navegador</th>
                <th>Origem</th>
                <th>Data/Hora</th>
              </tr>
            </thead>
            <tbody>
              ${rows}
            </tbody>
          </table>
        `;
      } catch (err) {
        document.getElementById('visitorsContainer').innerHTML = '<p class="empty-msg" style="color:#ff4444;">Erro ao carregar dados de visitantes.</p>';
      }
    }

    loadVisitors();
  </script>
</body>
</html>

