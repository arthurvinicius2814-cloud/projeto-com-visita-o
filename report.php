<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Reportar Item - Achados & Perdidos</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header>
    <nav>
      <a href="index.php">📊 Dashboard</a>
      <a href="report.php">➕ Reportar Item</a>
      <a href="achados_e_perdidos_visitors.php">👥 Visitantes</a>
      <a href="#" onclick="logout()">🚪 Sair</a>
    </nav>
  </header>

  <div class="container">
    <main>
      <div class="card" style="max-width: 700px; margin: 0 auto;">
        <h1>➕ REPORTAR ITEM</h1>
        <p style="text-align:center; color:#888; margin-bottom:2rem;">Cadastre um item perdido ou encontrado</p>
        
        <form id="reportForm" enctype="multipart/form-data">
          <input type="text" name="title" placeholder="Título do item (ex: Carteira preta de couro)" required>
          
          <textarea name="description" placeholder="Descrição detalhada (cor, marca, tamanho, características...)" required rows="4"></textarea>
          
          <input type="text" name="location" placeholder="Local aproximado onde foi perdido/encontrado" required>
          
          <input type="text" name="contact" placeholder="Seu contato (telefone, email ou WhatsApp)" required>
          
          <select name="type" required>
            <option value="">Selecione o tipo...</option>
            <option value="lost">📦 Item Perdido</option>
            <option value="found">✅ Item Encontrado</option>
          </select>
          
          <label style="color:#888; font-size:0.9rem; margin-bottom:0.5rem; display:block;">
            📷 Foto do item (opcional):
          </label>
          <input type="file" name="photo" accept="image/*">
          
          <div style="display:flex; gap:1rem; margin-top:1rem;">
            <button type="submit" class="btn" style="flex:1;">💾 Salvar Item</button>
            <a href="index.php" class="btn btn-secondary" style="flex:1; text-align:center; text-decoration:none; padding:15px 0;">❌ Cancelar</a>
          </div>
        </form>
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

    document.getElementById('reportForm').addEventListener('submit', async (e) => {
      e.preventDefault();
      const formData = new FormData(e.target);
      
      try {
        const res = await fetch('api.php?action=create', {
          method: 'POST',
          body: formData
        });
        
        const data = await res.json();
        if (data.success) {
          alert('Item reportado com sucesso!');
          window.location = 'index.php';
        } else {
          alert(data.error || 'Erro ao reportar item.');
        }
      } catch (err) {
        alert('Erro de conexão com o servidor.');
      }
    });
  </script>
</body>
</html>
