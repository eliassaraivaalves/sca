<?php
session_start();
if (!isset($_SESSION['logado'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Sistema de Manutenção – Início</title>
<style>
  :root {
    --primary: #2563eb;
    --primary-dark: #1d4ed8;
    --bg: #f2f4f8;
    --card-bg: #ffffff;
    --red: #e53e3e;
    --blue: #2563eb;
    --green: #22c55e;
    --shadow: rgba(0,0,0,0.1);
  }

  * {
    box-sizing: border-box;
    margin: 0; padding: 0;
  }

  body {
    font-family: Arial, sans-serif;
    background: var(--bg);
    color: #333;
    min-height: 100vh;
    padding: 20px;
    display: flex;
    flex-direction: column;
  }

  header {
    background: var(--primary);
    color: white;
    padding: 15px 25px;
    position: relative;
    text-align: center;
    font-size: 1.5rem;
    font-weight: 600;
    border-radius: 10px;
    user-select: none;
    margin-bottom: 40px;
  }

  a.logout-btn {
    position: absolute;
    right: 25px;
    top: 50%;
    transform: translateY(-50%);
    background-color: var(--red);
    color: white;
    font-weight: 600;
    text-decoration: none;
    padding: 8px 14px;
    border-radius: 6px;
    font-size: 1rem;
    transition: background-color 0.3s ease;
  }

  a.logout-btn:hover {
    background-color: #9b2c2c;
  }

  .category-grid {
    max-width: 900px;
    margin: 0 auto;
    display: flex;
    gap: 25px;
    justify-content: center;
  }

  .category-card {
    background: var(--card-bg);
    border-radius: 15px;
    padding: 35px 20px 30px 20px;
    text-align: center;
    box-shadow: 0 4px 15px var(--shadow);
    cursor: pointer;
    user-select: none;
    position: relative;
    flex: 1;
    max-width: 220px;
    transition: box-shadow 0.3s ease, transform 0.3s ease;
  }

  .category-card:hover {
    box-shadow: 0 6px 20px rgba(0,0,0,0.18);
    transform: translateY(-5px);
  }

  .category-card.active {
    box-shadow: 0 8px 28px rgba(0,0,0,0.28);
    transform: translateY(-8px);
    border: 3px solid var(--primary);
  }

  .category-card h3 {
    font-size: 1.35rem;
    color: var(--primary);
    margin-bottom: 15px;
    font-weight: 700;
  }

  .category-card p {
    font-size: 1rem;
    color: #444;
  }

  .category-icon {
    font-size: 50px;
    margin-bottom: 18px;
    user-select: none;
  }

  .category-arrow {
    position: absolute;
    top: 20px;
    right: 20px;
    font-size: 1.6rem;
    color: var(--primary);
    transition: transform 0.4s ease;
    pointer-events: none;
  }

  .category-card.active .category-arrow {
    transform: rotate(90deg);
  }

  .submenu-bar {
    position: fixed;
    bottom: 120px;
    left: 0;
    right: 0;
    background: var(--card-bg);
    box-shadow: 0 -2px 12px var(--shadow);
    padding: 15px 30px;
    display: flex;
    gap: 15px;
    justify-content: center;
    border-top: 2px solid var(--primary);
    z-index: 999;
  }

  .submenu-bar.hidden {
    display: none;
  }

  .sub-link-card {
    background: var(--card-bg);
    padding: 15px 20px;
    border-radius: 12px;
    box-shadow: 0 3px 12px var(--shadow);
    text-align: center;
    font-weight: 600;
    color: var(--primary);
    text-decoration: none;
    user-select: none;
    transition: background-color 0.3s ease, color 0.3s ease;
    display: flex;
    flex-direction: column;
    justify-content: center;
    cursor: pointer;
    min-width: 180px;
  }

  .sub-link-card:hover {
    background-color: var(--primary);
    color: white;
    box-shadow: 0 6px 20px rgba(0,0,0,0.25);
  }

  .sub-link-icon {
    font-size: 28px;
    margin-bottom: 8px;
  }

  main {
    flex-grow: 1;
    margin-bottom: 160px;
  }

  @media (max-width: 600px) {
    .category-grid {
      flex-wrap: wrap;
    }
    .submenu-bar {
      flex-wrap: wrap;
      padding: 10px 15px;
      gap: 10px;
      bottom: 140px;
    }
    .sub-link-card {
      min-width: 130px;
      font-size: 0.9rem;
    }
  }
</style>
</head>
<body>

<header>
  Sistema de Cadastro e Manutenção de Ativos - HRVJ
  <a href="logout.php" class="logout-btn" title="Sair do sistema">Sair</a>
</header>

<main>
  <div class="category-grid">

    <div class="category-card" data-target="impressoras">
      <div class="category-icon">🖨️</div>
      <h3>Impressoras</h3>
      <div class="category-arrow">▶</div>
      <p>Adicionar, gerenciar impressoras e manutenções.</p>
    </div>

    <div class="category-card" data-target="computadores">
      <div class="category-icon">💻</div>
      <h3>Computadores</h3>
      <div class="category-arrow">▶</div>
      <p>Cadastro e listagem de computadores e periféricos.</p>
    </div>

    <div class="category-card" data-target="telefones">
      <div class="category-icon">📞</div>
      <h3>Telefones</h3>
      <div class="category-arrow">▶</div>
      <p>Cadastro e listagem de ramais.</p>
    </div>

    <div class="category-card" data-target="switches">
      <div class="category-icon">🔀</div>
      <h3>Switches</h3>
      <div class="category-arrow">▶</div>
      <p>Cadastro e listagem de switches.</p>
    </div>

  </div>
</main>

<div class="submenu-bar hidden" id="submenuBar"></div>

<script>
  const categorias = {
    impressoras: [
      { href: 'impressoras.php', icon: '🖨️', text: 'Cadastro de Impressoras' },
      { href: 'listar_impressoras.php', icon: '📑', text: 'Listar Impressoras' },
      { href: 'checklist.php', icon: '🛠️', text: 'Registrar Manutenção' },
      { href: 'manutencoes.php', icon: '📋', text: 'Histórico de Manutenções' },
    ],
    computadores: [
      { href: 'cadastro_computadores.php', icon: '🖥️', text: 'Cadastro de Computadores' },
      { href: 'listar_computadores.php', icon: '📄', text: 'Listar Computadores' },
      { href: 'checklist_computador.php', icon: '🛠️', text: 'Registrar Manutenção' },
      { href: 'manutencoes_computador.php', icon: '📋', text: 'Histórico de Manutenções' },
    ],
    telefones: [
      { href: 'cadastro_ramais.php', icon: '📟', text: 'Cadastro de Ramais' },
      { href: 'listar_ramais.php', icon: '📞', text: 'Listar Ramais' },
      { href: 'checklist_telefone.php', icon: '🛠️', text: 'Registrar Manutenção' },
      { href: 'manutencoes_telefone.php', icon: '📋', text: 'Histórico de Manutenções' }
    ],
    switches: [
      { href: 'cadastro_switches.php', icon: '🖧', text: 'Cadastro de Switches' },
      { href: 'listar_switches.php', icon: '📑', text: 'Listar Switches' },
    ]
  };

  const cards = document.querySelectorAll('.category-card');
  const submenuBar = document.getElementById('submenuBar');
  let ativo = null;

  function abrirCategoria(target) {
    submenuBar.innerHTML = '';
    categorias[target].forEach(link => {
      const a = document.createElement('a');
      a.href = link.href;
      a.className = 'sub-link-card';
      a.title = link.text;
      a.innerHTML = `<span class="sub-link-icon">${link.icon}</span>${link.text}`;
      submenuBar.appendChild(a);
    });
    submenuBar.classList.remove('hidden');
    cards.forEach(c => c.classList.remove('active'));
    const currentCard = document.querySelector(`[data-target="${target}"]`);
    if (currentCard) currentCard.classList.add('active');
    ativo = target;
    sessionStorage.setItem('submenuAtivo', target);
  }

  cards.forEach(card => {
    card.addEventListener('click', () => {
      const target = card.getAttribute('data-target');
      if (ativo === target) {
        submenuBar.classList.add('hidden');
        card.classList.remove('active');
        ativo = null;
        submenuBar.innerHTML = '';
        sessionStorage.removeItem('submenuAtivo');
      } else {
        abrirCategoria(target);
      }
    });
  });

  document.body.addEventListener('click', e => {
    if (!e.target.closest('.category-card') && !e.target.closest('.submenu-bar')) {
      submenuBar.classList.add('hidden');
      cards.forEach(c => c.classList.remove('active'));
      ativo = null;
      submenuBar.innerHTML = '';
      sessionStorage.removeItem('submenuAtivo');
    }
  });

  // Restaurar submenu aberto
  window.addEventListener('load', () => {
    const lastSubmenu = sessionStorage.getItem('submenuAtivo');
    if (lastSubmenu && categorias[lastSubmenu]) {
      abrirCategoria(lastSubmenu);
    }
  });
</script>

</body>
</html>
