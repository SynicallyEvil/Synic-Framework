/**
 * Synic Live browser bridge.
 *
 * The server owns rendering and signs public component state. The browser only
 * sends a registered component alias, action, arguments, state, and signature.
 */
document.addEventListener('click', async (event) => {
  const trigger = event.target.closest('[data-syn-action]');
  if (!trigger) return;

  const root = trigger.closest('[data-syn-live-endpoint]');
  if (!root) return;

  event.preventDefault();
  trigger.disabled = true;

  try {
    const response = await fetch(root.dataset.synLiveEndpoint, {
      method: 'POST',
      credentials: 'same-origin',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json'
      },
      body: JSON.stringify({
        component: root.dataset.synComponent,
        action: trigger.dataset.synAction,
        arguments: [],
        state: JSON.parse(root.dataset.synState || '{}'),
        signature: root.dataset.synSignature || ''
      })
    });

    const snapshot = await response.json();
    if (!response.ok || snapshot.ok === false) {
      throw new Error(snapshot.error || `Synic Live request failed: ${response.status}`);
    }

    root.innerHTML = snapshot.html;
    root.dataset.synState = JSON.stringify(snapshot.state);
    root.dataset.synSignature = snapshot.signature;
  } catch (error) {
    console.error('[Synic Live]', error);
    root.dispatchEvent(new CustomEvent('synic:live-error', { detail: error }));
  } finally {
    trigger.disabled = false;
  }
});
