// ============================================================
// ACHADOS & PERDIDOS - Backend puro em JavaScript (localStorage)
// Compatível com GitHub Pages
// ============================================================

const DB_KEYS = {
  USERS: 'achados_users',
  ITEMS: 'achados_items',
  SESSION: 'achados_session'
};

// ==================== HELPERS ====================
function generateId() {
  return Date.now().toString(36) + Math.random().toString(36).substr(2, 9);
}

function nowISO() {
  return new Date().toISOString();
}

function hashPassword(pw) {
  // Simulação de hash (base64) — suficiente para demo estática
  return btoa(pw);
}

function verifyPassword(pw, hash) {
  return btoa(pw) === hash;
}

function getStorage(key, fallback) {
  try {
    const raw = localStorage.getItem(key);
    return raw ? JSON.parse(raw) : fallback;
  } catch {
    return fallback;
  }
}

function setStorage(key, value) {
  localStorage.setItem(key, JSON.stringify(value));
}

function escapeHtml(text) {
  if (!text) return '';
  const map = { '&': '&amp;', '<': '<', '>': '>', '"': '"' };
  return text.replace(/[&<>"]/g, m => map[m]);
}

// ==================== DB / MODEL ====================
function initDB() {
  const users = getStorage(DB_KEYS.USERS, []);
  if (!users.find(u => u.username === 'admin')) {
    users.push({
      id: generateId(),
      username: 'admin',
      password: hashPassword('123456'),
      created_at: nowISO()
    });
    setStorage(DB_KEYS.USERS, users);
  }
  if (!localStorage.getItem(DB_KEYS.ITEMS)) {
    setStorage(DB_KEYS.ITEMS, []);
  }
}

function getUsers() {
  return getStorage(DB_KEYS.USERS, []);
}

function getItems() {
  return getStorage(DB_KEYS.ITEMS, []);
}

function saveItem(item) {
  const items = getItems();
  items.push(item);
  setStorage(DB_KEYS.ITEMS, items);
}

function updateItem(id, updates) {
  const items = getItems();
  const idx = items.findIndex(i => i.id === id);
  if (idx !== -1) {
    items[idx] = { ...items[idx], ...updates };
    setStorage(DB_KEYS.ITEMS, items);
  }
}

function deleteItem(id) {
  const items = getItems().filter(i => i.id !== id);
  setStorage(DB_KEYS.ITEMS, items);
}

function getSession() {
  return getStorage(DB_KEYS.SESSION, { logged_in: false, username: '' });
}

function setSession(session) {
  setStorage(DB_KEYS.SESSION, session);
}

function clearSession() {
  setStorage(DB_KEYS.SESSION, { logged_in: false, username: '' });
}

// ==================== AUTH API ====================
function apiRegister(username, password) {
  username = (username || '').trim();
  if (username.length < 3) return { success: false, error: 'Usuário precisa ter pelo menos 3 caracteres' };
  if (password.length < 4) return { success: false, error: 'Senha precisa ter pelo menos 4 caracteres' };

  const users = getUsers();
  if (users.find(u => u.username === username)) {
    return { success: false, error: 'Este usuário já existe' };
  }

  users.push({
    id: generateId(),
    username,
    password: hashPassword(password),
    created_at: nowISO()
  });
  setStorage(DB_KEYS.USERS, users);
  return { success: true, message: 'Conta criada com sucesso!' };
}

function apiLogin(username, password) {
  const users = getUsers();
  const user = users.find(u => u.username === username);
  if (user && verifyPassword(password, user.password)) {
    setSession({ logged_in: true, username: user.username, user_id: user.id });
    return { success: true, username: user.username };
  }
  return { success: false, error: 'Credenciais inválidas' };
}

function apiCheck() {
  const s = getSession();
  return { logged_in: s.logged_in, username: s.username || '' };
}

function apiLogout() {
  clearSession();
  return { success: true };
}

// ==================== CRUD API ====================
function apiList() {
  if (!getSession().logged_in) return { error: 'Login required' };
  return getItems().sort((a, b) => new Date(b.date) - new Date(a.date));
}

function apiCreate(data) {
  if (!getSession().logged_in) return { error: 'Login required' };
  const item = {
    id: generateId(),
    title: data.title || '',
    description: data.description || '',
    location: data.location || '',
    contact: data.contact || '',
    type: data.type || 'lost',
    photo: data.photo || '',
    date: nowISO(),
    resolved: 0,
    user_id: getSession().user_id || null
  };
  saveItem(item);
  return { success: true, id: item.id };
}

function apiToggle(id) {
  if (!getSession().logged_in) return { error: 'Login required' };
  const items = getItems();
  const item = items.find(i => i.id === id);
  if (item) {
    item.resolved = item.resolved ? 0 : 1;
    setStorage(DB_KEYS.ITEMS, items);
    return { success: true };
  }
  return { error: 'Item não encontrado' };
}

function apiDelete(id) {
  if (!getSession().logged_in) return { error: 'Login required' };
  deleteItem(id);
  return { success: true };
}

// ==================== INIT ====================
initDB();

