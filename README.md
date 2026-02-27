# 📋 Depoimentos Acadêmicos

Formulário web para coleta de depoimentos de estudantes, desenvolvido com **HTML**, **CSS** e **PHP**.

Projeto desenvolvido como atividade prática da disciplina de **Desenvolvimento Web — Cliente/Servidor**.

---

## 📁 Estrutura do projeto

```
depoimentos-academicos/
├── index.html       ← Formulário principal
├── processar.php    ← Processamento dos dados no servidor
├── style.css        ← Estilos visuais
└── README.md        ← Este arquivo
```

---

## 📝 Campos do formulário

| Campo        | Tipo     | Obrigatório |
|--------------|----------|-------------|
| Nome         | text     | ✅ Sim       |
| E-mail       | email    | ✅ Sim       |
| Curso        | text     | ❌ Não       |
| Depoimento   | textarea | ✅ Sim       |

---

## ▶️ Como rodar o projeto

Para rodar localmente, você precisa de um servidor PHP. As opções mais simples são:

### Opção 1 — PHP embutido (recomendado)
```bash
# Dentro da pasta do projeto:
php -S localhost:8000

# Abra no navegador:
# http://localhost:8000
```

### Opção 2 — XAMPP / WAMP
1. Copie a pasta `depoimentos-academicos/` para dentro de `htdocs/` (XAMPP) ou `www/` (WAMP)
2. Inicie o Apache no painel do XAMPP/WAMP
3. Acesse: `http://localhost/depoimentos-academicos/`

---

## 💡 Conceitos utilizados

- **HTML**: Estrutura semântica do formulário
- **`<textarea>`**: Campo de texto com múltiplas linhas
- **`required`**: Validação nativa do HTML5
- **`method="POST"`**: Envio seguro dos dados
- **PHP `$_POST`**: Captura dos dados do formulário no servidor
- **`htmlspecialchars()`**: Proteção contra XSS
- **`filter_var(FILTER_VALIDATE_EMAIL)`**: Validação de e-mail no PHP
- **`trim()`**: Remoção de espaços em branco
- **CSS**: Estilização completa e responsiva

---

## 👨‍💻 Autor

[Seu Nome] — [Curso] — [Instituição] — [Ano]
