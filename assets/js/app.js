const app = document.querySelector('#app');
const modal = document.querySelector('#modal');
const modalContent = document.querySelector('#modalContent');
const toastEl = document.querySelector('#toast');
const params = new URLSearchParams(location.search);

function toast(message) {
  toastEl.textContent = message;
  toastEl.classList.add('show');
  setTimeout(() => toastEl.classList.remove('show'), 2400);
}

async function api(action, body = null, method = body ? 'POST' : 'GET') {
  const url = new URL('api.php', location.href);
  url.searchParams.set('action', action);
  const options = { method, headers: {} };
  if (body) {
    options.headers['Content-Type'] = 'application/json';
    options.body = JSON.stringify(body);
  }
  const response = await fetch(url, options);
  const data = await response.json();
  if (!response.ok) throw new Error(data.error || 'Error');
  return data;
}

function money(cents) {
  return '$' + (Number(cents || 0) / 100).toLocaleString('es-MX');
}

function openModal(html) {
  modalContent.innerHTML = html;
  if (!modal.open) modal.showModal();
}

function closeModal() { if (modal.open) modal.close(); }
modal.addEventListener('click', event => {
  if (event.target === modal) closeModal();
});

async function boot() {
  const hash = location.hash.toLowerCase();
  if (hash === '#meseros' || params.get('view') === 'meseros') return staffLogin('waiter');
  if (hash === '#admin' || params.get('view') === 'admin') return staffLogin('admin');
  const me = await api('me');
  if (me.user) {
    if (location.hash === '#staff') return me.user.role === 'waiter' ? waiterApp(me.user) : adminApp(me.user);
  }
  publicApp();
}

async function publicApp() {
  const data = await api('public', null, 'GET');
  let category = 'sug';
  const cart = JSON.parse(localStorage.getItem('md-cart') || '[]');
  app.innerHTML = `
    <main class="shell">
      ${params.get('mesa') ? '' : ''}
      <header class="topbar">
        <div class="brand"><span class="brand-mark">MD</span><span>${escapeHtml(data.settings.restaurant_name || 'Mesa Dorada')}</span></div>
        <button class="pill" data-action="staff">Personal</button>
      </header>
      <section class="menu-head">
        <h1>Carta</h1>
        <p>${escapeHtml(data.settings.restaurant_tagline || 'Cocina del mar · La Paz')}</p>
      </section>
      <nav class="category-nav" id="categories">
        ${data.categories.map((cat,index) => `<button class="pill ${index === 0 ? 'active' : ''}" data-category="${cat.slug}">${escapeHtml(cat.name)}</button>`).join('')}
      </nav>
      <section class="menu-grid" id="dishGrid"></section>
      <div class="bottom-cart">
        <button data-action="waiter">Solicitar mesero</button>
        <button data-action="bill">Pedir cuenta</button>
        <button data-action="cart">Mi pedido (${cart.length})</button>
      </div>
    </main>`;

  function renderCategory(slug) {
    category = slug;
    document.querySelectorAll('[data-category]').forEach(button => button.classList.toggle('active', button.dataset.category === slug));
    const dishes = data.dishes.filter(dish => String(dish.categories || '').split(',').includes(slug));
    document.querySelector('#dishGrid').innerHTML = dishes.map(dish => `
      <article class="dish-row">
        <div>
          ${dish.recommended == 1 ? '<span class="recommended">★ Recomendado</span>' : ''}
          <h2 class="dish-name">${escapeHtml(dish.name)}</h2>
          <p class="dish-desc">${escapeHtml(dish.description || '')}</p>
          <span class="dish-price">${money(dish.price_cents)}</span>
        </div>
        <div class="dish-photo">
          <img src="imagenes/${encodeURIComponent(dish.photo || 'mar-terraza-la-paz.jpg')}" alt="${escapeHtml(dish.name)}" loading="lazy">
          <button class="add-btn" data-dish="${dish.id}" aria-label="Agregar ${escapeHtml(dish.name)}">+</button>
        </div>
      </article>`).join('');
  }
  renderCategory(category);

  app.addEventListener('click', async event => {
    const cat = event.target.closest('[data-category]');
    if (cat) return renderCategory(cat.dataset.category);
    const dishButton = event.target.closest('[data-dish]');
    if (dishButton) {
      const dish = data.dishes.find(item => item.id == dishButton.dataset.dish);
      cart.push({id:dish.id,name:dish.name,price:dish.price_cents,qty:1});
      localStorage.setItem('md-cart', JSON.stringify(cart));
      document.querySelector('[data-action="cart"]').textContent = `Mi pedido (${cart.length})`;
      toast(`${dish.name} agregado`);
    }
    const action = event.target.closest('[data-action]');
    if (!action) return;
    if (action.dataset.action === 'staff') location.hash = '#meseros';
    if (action.dataset.action === 'cart') openCart(cart);
    if (action.dataset.action === 'waiter') toast('Tu mesero ya va por ti');
    if (action.dataset.action === 'bill') toast('Tu cuenta va en camino');
  });
}

function openCart(cart) {
  const total = cart.reduce((sum,item) => sum + item.price * item.qty,0);
  openModal(`
    <h2>Mi pedido</h2>
    ${cart.length ? cart.map((item,index) => `<div class="crud-row"><strong>${item.qty} × ${escapeHtml(item.name)}</strong><button class="pill" data-remove="${index}">Quitar</button></div>`).join('') : '<p>Aún no has agregado platos.</p>'}
    ${cart.length ? `<button class="pill primary" id="sendOrder" style="margin-top:16px">Enviar pedido al mesero · ${money(total)}</button>` : ''}
  `);
  modalContent.querySelectorAll('[data-remove]').forEach(button => button.addEventListener('click', () => {
    cart.splice(Number(button.dataset.remove),1);
    localStorage.setItem('md-cart',JSON.stringify(cart));
    closeModal();
    document.querySelector('[data-action="cart"]').textContent = `Mi pedido (${cart.length})`;
  }));
  const send = modalContent.querySelector('#sendOrder');
  if (send) send.addEventListener('click', async () => {
    const table = params.get('mesa') || prompt('Escribe tu mesa, por ejemplo A2');
    if (!table) return;
    try {
      await api('order',{table,items:cart,total});
      cart.splice(0,cart.length);
      localStorage.setItem('md-cart','[]');
      closeModal();
      toast('¡Pedido enviado! Tu mesero ya lo recibió.');
    } catch (error) { toast(error.message); }
  });
}

function staffLogin(role) {
  const admin = role === 'admin';
  app.innerHTML = `
    <main class="login-wrap">
      <section class="login-card">
        <span class="recommended">Mesa Dorada · Personal</span>
        <h1>${admin ? 'Entrada del administrador' : '¿Quién eres?'}</h1>
        ${admin ? `
          <form class="login-form" id="loginForm">
            <label class="field">Correo<input type="email" name="email" value="" required></label>
            <label class="field">Contraseña<input type="password" name="password" required></label>
            <button class="pill primary" type="submit">Entrar</button>
          </form>` : `
          <form class="login-form" id="pinForm">
            <label class="field">PIN<input type="password" name="pin" inputmode="numeric" maxlength="6" placeholder="••••" required></label>
            <label class="field">Perfil
              <select name="role"><option value="waiter">Mesero</option></select>
            </label>
            <button class="pill primary" type="submit">Entrar</button>
          </form>`}
        <button class="pill" id="backClient" style="margin-top:12px">Volver a la carta</button>
      </section>
    </main>`;
  document.querySelector('#backClient').addEventListener('click', () => { history.pushState({},'',location.pathname); boot(); });
  const form = document.querySelector(admin ? '#loginForm' : '#pinForm');
  form.addEventListener('submit', async event => {
    event.prevent = true;
    event.preventDefault();
    const body = Object.fromEntries(new FormData(form));
    if (!admin) body.role = 'waiter';
    try {
      const result = await api('login',body,'POST');
      location.hash = result.user.role === 'waiter' ? '#staff' : '#staff';
      boot();
    } catch(error) { toast(error.message); }
  });
}

async function waiterApp(user) {
  const data = await api('tables',null,'GET');
  const zones = {};
  data.tables.forEach(table => (zones[table.zone_letter] ||= {name:table.zone,tables:[]}).tables.push(table));
  app.innerHTML = `
    <main class="staff-layout">
      <section class="staff-main">
        <header class="staff-header">
          <div><span class="brand-mark" style="display:inline-grid;margin-right:8px">${initials(user.name)}</span><strong>Mesas</strong></div>
          <div class="top-actions"><button class="pill" id="reservations">Reservas</button><button class="pill" id="adminView">Administrador</button><button class="pill" id="logout">Salir</button></div>
        </header>
        ${Object.entries(zones).map(([letter,zone]) => `
          <section class="zone-block"><div class="zone-title"><strong>${letter} · ${escapeHtml(zone.name)}</strong><span>${zone.tables.filter(t=>t.status==='occupied').length}/${zone.tables.length} ocupadas</span></div>
          <div class="table-grid">${zone.tables.map(tableCard).join('')}</div></section>`).join('')}
      </section>
      <aside class="staff-side">
        <div class="crud-row"><strong>${escapeHtml(user.name)}</strong><button class="pill" id="logoutSide">Salir</button></div>
      </aside>
    </main>`;
  bindStaffActions();
  document.querySelector('#logout').addEventListener('click',logout);
  document.querySelector('#logoutSide').addEventListener('click',logout);
  document.querySelector('#reservations').addEventListener('click',reservations);
  document.querySelector('#adminView').addEventListener('click',() => location.hash='#admin');
}

function tableCard(table) {
  return `<button class="table-card ${table.status}" data-table="${table.code}">
    <div class="table-code"><span>${table.code}</span><span>${table.opened_at ? 'Abierta' : ''}</span></div>
    <div class="table-meta">${statusText(table.status)} · ${table.guests || 0} pers.</div>
  </button>`;
}

function statusText(status) {
  return ({free:'Libre',occupied:'Ocupada',new_order:'Pedido nuevo',waiter:'Llama al mesero',bill:'Pide la cuenta',reserved:'Reservada'})[status] || status;
}

function bindStaffActions() {
  document.querySelectorAll('[data-table]').forEach(button => button.addEventListener('click', () => openTable(button.dataset.table)));
}

async function openTable(code) {
  openModal(`
    <h2>Mesa ${code}</h2>
    <div class="form-row">
      <label class="field">Comensales<input id="guests" type="number" min="1" max="20" value="2"></label>
      <label class="field">Nombre<input id="guestName" placeholder="Nombre opcional"></label>
    </div>
    <div class="top-actions" style="margin-top:16px">
      <button class="pill primary" id="startTable">Iniciar mesa</button>
      <button class="pill" id="servedTable">Atender mesa</button>
      <button class="pill dark" id="freeTable">Liberar mesa</button>
    </div>
  `);
  modalContent.querySelector('#startTable').addEventListener('click',()=>tableAction(code,'start'));
  modalContent.querySelector('#servedTable').addEventListener('click',()=>tableAction(code,'served'));
  modalContent.querySelector('#freeTable').addEventListener('click',()=>tableAction(code,'free'));
}

async function tableAction(code,kind) {
  try {
    await api('table_action',{code,kind,guests:modalContent.querySelector('#guests')?.value || 2,name:modalContent.querySelector('#guestName')?.value || ''},'POST');
    closeModal(); toast(`Mesa ${code} actualizada`);
    boot();
  } catch(error){ toast(error.message); }
}

async function reservations() {
  const data = await api('reservations',null,'GET');
  openModal(`
    <h2>Reservas</h2>
    <div class="crud-list">${data.reservations.length ? data.reservations.map(r=>`<div class="crud-row"><div><strong>${escapeHtml(r.guest_name)}</strong><br>${r.table_code} · ${r.reservation_at} · ${r.guests} pers.</div></div>`).join('') : '<p>No hay reservas próximas.</p>'}</div>
  `);
}

async function adminApp(user) {
  const [tablesData,dishesData,usersData] = await Promise.all([
    api('tables'),api('dishes'),api('users')
  ]);
  app.innerHTML = `
    <main class="shell">
      <header class="admin-head">
        <div class="staff-header"><div class="brand"><span class="brand-mark" style="border-color:#fff">MD</span>Administración</div><div class="top-actions"><button class="pill" id="logoutAdmin">Salir</button></div></div>
        <nav class="admin-tabs"><button data-admin-tab="live">Sala en vivo</button><button data-admin-tab="menu">Carta</button><button data-admin-tab="team">Equipo</button><button data-admin-tab="reservations">Reservas</button></nav>
      </header>
      <section class="admin-section" id="adminContent"></section>
    </main>`;
  document.querySelector('#logoutAdmin').addEventListener('click',logout);
  document.querySelectorAll('[data-admin-tab]').forEach(button => button.addEventListener('click',()=>renderAdminTab(button.dataset.adminTab,tablesData,dishesData,usersData)));
  renderAdminTab('live',tablesData,dishesData,usersData);
}

function renderAdminTab(tab,tablesData,dishesData,usersData) {
  const content=document.querySelector('#adminContent');
  if(tab==='live'){
    const occupied=tablesData.tables.filter(t=>t.status==='occupied'||t.status==='new_order'||t.status==='waiter'||t.status==='bill').length;
    content.innerHTML=`<div class="stats"><div class="stat"><strong>${occupied}</strong>Mesas ocupadas</div><div class="stat"><strong>${tablesData.tables.reduce((sum,t)=>sum+(t.guests||0),0)}</strong>Comensales</div><div class="stat"><strong>${tablesData.tables.filter(t=>t.status==='new_order'||t.status==='waiter'||t.status==='bill').length}</strong>Por atender</div></div>
      <div class="staff-layout" style="margin-top:20px"><div class="staff-main">${tablesData.tables.map(tableCard).join('')}</div></div>`;
    bindStaffActions();
  }
  if(tab==='menu'){
    content.innerHTML=`<h1>Carta y platos</h1><div class="crud-list">${dishesData.dishes.map(d=>`<div class="crud-row"><div><strong>${escapeHtml(d.name)}</strong><br>${money(d.price_cents)} · ${d.hidden?'Oculto':'Visible'}</div><button class="pill" data-edit-dish="${d.id}">Editar</button></div>`).join('')}</div>`;
  }
  if(tab==='team'){
    content.innerHTML=`<h1>Equipo</h1><div class="crud-list">${usersData.users.map(u=>`<div class="crud-row"><div><strong>${escapeHtml(u.name)}</strong><br>${u.role} · ${u.active?'Activo':'Inactivo'}${u.pin?' · PIN '+u.pin:''}</div></div>`).join('')}</div>`;
  }
  if(tab==='reservations') return reservations();
}

async function logout() {
  await api('logout');
  history.pushState({},'',location.pathname);
  boot();
}

function initials(name) {
  return name.split(/\s+/).map(p=>p[0]).join('').slice(0,2).toUpperCase();
}

function escapeHtml(value) {
  return String(value ?? '').replace(/[&<>"']/g,char=>({ '&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;' })[char]);
}

boot().catch(error => {
  app.innerHTML = `<main class="login-wrap"><section class="login-card"><h1>No fue posible conectar</h1><p>${escapeHtml(error.message)}</p><p>Ejecuta setup.php para crear la base de datos.</p></section></main>`;
});
