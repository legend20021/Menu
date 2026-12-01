(function () {
  const syncedKey = 'mesa-dorada:db:synced-events';
  const rosterKey = 'mesa-dorada:db:synced-roster';
  let synced = {};
  try { synced = JSON.parse(localStorage.getItem(syncedKey) || '{}'); } catch (_) {}
  let rosterFingerprint = localStorage.getItem(rosterKey) || '';
  let syncingEvents = false;

  function hasStaffSession() {
    return ['admin', 'waiter'].some((role) => {
      try {
        const session = JSON.parse(localStorage.getItem(`mesa-dorada:auth:${role}`) || 'null');
        return typeof session?.id === 'string' && session.id.length > 0;
      } catch (_) {
        return false;
      }
    });
  }

  async function post(action, body) {
    try {
      const response = await fetch('api.php?action=' + encodeURIComponent(action), {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(body)
      });
      return await response.json();
    } catch (_) {
      return null;
    }
  }

  async function syncEvents() {
    if (syncingEvents) return;
    syncingEvents = true;
    try {
      let events;
      try {
        events = JSON.parse(localStorage.getItem('mesa-dorada:day-log') || '[]');
      } catch (_) {
        return;
      }
      if (!Array.isArray(events)) return;

      for (const event of events) {
        const fingerprint = JSON.stringify(event);
        if (synced[fingerprint]) continue;
        if (!event.table) continue;

        let action = null;
        let body = { code: event.table };
        if (event.t === 'start') {
          action = 'table_action';
          body = { code: event.table, kind: 'start', guests: event.guests || 1, name: event.name || '' };
        } else if (event.t === 'free') {
          action = 'table_action';
          body = { code: event.table, kind: 'free' };
        } else if (event.t === 'served') {
          action = 'table_action';
          body = { code: event.table, kind: 'served' };
        } else if (event.t === 'order') {
          action = 'order';
          body = { table: event.table, items: event.items || [], total: event.total || 0 };
        } else if (event.t === 'cart') {
          action = 'cart';
          body = { table: event.table, items: event.items || [] };
        }

        if (action === 'table_action' && !hasStaffSession()) continue;
        if (action) {
          const result = await post(action, body);
          if (result && result.error) continue;
          synced[fingerprint] = true;
        }
      }
      try { localStorage.setItem(syncedKey, JSON.stringify(synced)); } catch (_) {}
    } finally {
      syncingEvents = false;
    }
  }

  async function syncRoster() {
    let session;
    let config;
    try {
      session = JSON.parse(localStorage.getItem('mesa-dorada:auth:admin') || 'null');
      config = JSON.parse(localStorage.getItem('mesa-dorada:config') || 'null');
    } catch (_) {
      return;
    }
    if (!session?.dbUser || !Array.isArray(config?.team)) return;
    const profiles = config.team.map(({ name, pin, role, color, active }) => ({
      name, pin, role, color, active: active !== false
    }));
    const fingerprint = JSON.stringify(profiles);
    if (fingerprint === rosterFingerprint) return;

    try {
      const current = await fetch('api.php?action=me', { credentials: 'same-origin' });
      if (!current.ok) throw new Error('No se pudo verificar la sesión del superadministrador.');
      const identity = await current.json();
      if (identity.user?.role !== 'superadmin') return;

      const response = await fetch('api.php?action=sync_users', {
        method: 'POST',
        credentials: 'same-origin',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ users: profiles })
      });
      const result = await response.json();
      if (!response.ok) throw new Error(result.error || 'No se pudieron guardar los perfiles.');
      rosterFingerprint = fingerprint;
      localStorage.setItem(rosterKey, fingerprint);
    } catch (error) {
      console.error('Mesa Dorada: no se pudieron sincronizar los perfiles con la base de datos.', error);
    }
  }

  window.addEventListener('storage', () => {
    syncEvents();
    syncRoster();
  });
  window.addEventListener('mesa:config', syncRoster);
  syncEvents();
  syncRoster();
  setInterval(syncEvents, 1500);
  setInterval(syncRoster, 3000);
})();
