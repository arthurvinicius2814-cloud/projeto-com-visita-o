<div align="center">

# 🌌 Sistema Achados & Perdidos

[![HTML5](https://img.shields.io/badge/HTML5-E34F26?logo=html5&logoColor=white)](https://developer.mozilla.org/pt-BR/docs/Web/HTML)
[![CSS3](https://img.shields.io/badge/CSS3-1572B6?logo=css3&logoColor=white)](https://developer.mozilla.org/pt-BR/docs/Web/CSS)
[![JavaScript](https://img.shields.io/badge/JavaScript-F7DF1E?logo=javascript&logoColor=black)](https://developer.mozilla.org/pt-BR/docs/Web/JavaScript)
[![License](https://img.shields.io/badge/License-MIT-green.svg)](LICENSE)

**Sistema profissional para gerenciamento de itens perdidos e encontrados**  
*100% estático — roda direto no GitHub Pages, sem servidor!*

[🚀 Demonstração ao vivo](https://seuusuario.github.io/achados-perdidos/login.html) • [Funcionalidades](#-funcionalidades) • [Como usar](#-como-usar) • [Screenshots](#-screenshots)

</div>

---

## ✨ Funcionalidades

- ✅ **Cadastro de itens perdidos e encontrados**
- ✅ **Upload de fotos** (base64, armazenado no navegador)
- ✅ **Filtros e busca** em tempo real
- ✅ **Marcar como resolvido / reabrir**
- ✅ **Excluir itens**
- ✅ **Estatísticas em tempo real** (total, perdidos, encontrados, resolvidos)
- ✅ **Login e cadastro de usuários** (localStorage)
- ✅ **Zero backend** — tudo roda no navegador
- ✅ **Design futurista responsivo** — funciona no celular

---

## 🚀 Como usar

### Localmente

1. Clone ou baixe este repositório
2. Abra o arquivo `login.html` no navegador
3. Faça login com:
   - **Usuário:** `admin`
   - **Senha:** `123456`
4. Ou crie uma nova conta!

### GitHub Pages

1. Fork este repositório
2. Vá em **Settings > Pages**
3. Em **Source**, selecione a branch `main` e pasta `/ (root)`
4. Acesse: `https://seuusuario.github.io/achados-perdidos/login.html`

> ⚠️ **Importante:** No GitHub Pages, acesse pelo `login.html` (ou `index.html` que redireciona). Os dados ficam salvos no `localStorage` do navegador de cada usuário.

---

## 📁 Estrutura do Projeto

```
achados_perdidos/
├── index.html          # Dashboard principal
├── login.html          # Tela de login e registro
├── report.html         # Formulário de novo item
├── app.js              # Backend completo em JS (localStorage)
├── style.css           # Design futurista com animações
├── LICENSE             # Licença MIT
└── README.md           # Documentação
```

---

## 🖼️ Screenshots

| Dashboard | Login | Reportar Item |
|-----------|-------|---------------|
| Estatísticas, filtros e lista de itens | Login/cadastro com tabs | Formulário com upload de foto |

---

## 🔧 Tecnologias

| Tecnologia | Uso |
|---|---|
| HTML5 | Estrutura das páginas |
| CSS3 | Estilos futuristas, animações, responsividade |
| JavaScript | Lógica, localStorage, CRUD, autenticação |
| localStorage | Banco de dados no navegador |

---

## 🤝 Contribuição

Contribuições são bem-vindas!

1. Faça um **Fork** do projeto
2. Crie uma branch: `git checkout -b feature/nova-feature`
3. Commit suas alterações: `git commit -m 'feat: adiciona nova feature'`
4. Push para a branch: `git push origin feature/nova-feature`
5. Abra um **Pull Request**

---

## 📝 Licença

Este projeto está licenciado sob a licença MIT — veja o arquivo [LICENSE](LICENSE) para detalhes.

---

<div align="center">

**Desenvolvido com 💜 para facilitar a vida de quem perdeu ou encontrou algo!**

</div>

