/**
 * Synic Live browser bridge.
 *
 * Supports explicit actions, two-way data-syn-model binding, loading states,
 * CSRF headers, server-dispatched browser events, and signed server state.
 */
(() => {
  const roots = () => document.querySelectorAll('[data-syn-live-endpoint]');

  const setLoading = (root, loading) => {
    root.dataset.synLoading = loading ? 'true' : 'false';
    root.querySelectorAll('[data-syn-loading]').forEach((el) => {
      el.hidden = !loading;
    });
    root.querySelectorAll('[data-syn-action]').forEach((el) => {
      el.disabled = loading;
    });
  };

  const collectUpdates = (root) => {
    const updates = {};
    root.querySelectorAll('[data-syn-model]').forEach((el) => {
      const key = el.dataset.synModel;
      if (!key) return;
      if (el.type === 'checkbox') updates[key] = !!el.checked;
      else updates[key] = el.value;
    });
    return updates;
  };

  const request = async (root, action = '', args = []) => {
    setLoading(root, true);
    try {
      const response = await fetch(root.dataset.synLiveEndpoint, {
        method: 'POST',
        credentials: 'same-origin',
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
          'X-CSRF-TOKEN': root.dataset.synCsrf || ''
        },
        body: JSON.stringify({
          component: root.dataset.synComponent,
          action,
          arguments: args,
          updates: collectUpdates(root),
          state: JSON.parse(root.dataset.synState || '{}'),
          signature: root.dataset.synSignature || ''
        })
      });

      const snapshot = await response.json();
      if (!response.ok || snapshot.ok === false) {
        root.dispatchEvent(new CustomEvent('synic:live-error', { detail: snapshot }));
        throw new Error(snapshot.error || `Synic Live request failed: ${response.status}`);
      }

      root.innerHTML = snapshot.html;
      root.dataset.synState = JSON.stringify(snapshot.state || {});
      root.dataset.synSignature = snapshot.signature || '';
      (snapshot.events || []).forEach((event) => {
        root.dispatchEvent(new CustomEvent(event.name, { detail: event.detail || {}, bubbles: true }));
      });
      root.dispatchEvent(new CustomEvent('synic:live-updated', { detail: snapshot, bubbles: true }));
    } finally {
      setLoading(root, false);
    }
  };

  document.addEventListener('click', (event) => {
    const trigger = event.target.closest('[data-syn-action]');
    if (!trigger) return;
    const root = trigger.closest('[data-syn-live-endpoint]');
    if (!root) return;
    event.preventDefault();
    request(root, trigger.dataset.synAction || '').catch((error) => console.error('[Synic Live]', error));
  });

  document.addEventListener('change', (event) => {
    const input = event.target.closest('[data-syn-model][data-syn-model-live]');
    if (!input) return;
    const root = input.closest('[data-syn-live-endpoint]');
    if (root) request(root).catch((error) => console.error('[Synic Live]', error));
  });

  roots().forEach((root) => root.querySelectorAll('[data-syn-loading]').forEach((el) => { el.hidden = true; }));
})();
