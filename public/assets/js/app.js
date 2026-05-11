let deferredInstallPrompt = null;
let adminAudioContext = null;

window.addEventListener('beforeinstallprompt', (event) => {
  event.preventDefault();
  deferredInstallPrompt = event;
  document.querySelectorAll('[data-install-admin-app]').forEach((button) => {
    button.hidden = false;
  });
});

window.addEventListener('appinstalled', () => {
  deferredInstallPrompt = null;
  showToast('Application ajoutee a l ecran d accueil.', true);
  document.querySelectorAll('[data-install-admin-app]').forEach((button) => {
    button.hidden = true;
  });
});

document.addEventListener('DOMContentLoaded', () => {
  const navbar = document.querySelector('.app-navbar');
  const appBase = document.body?.dataset.appBase || '';
  const adminIsAuthenticated = document.body?.dataset.adminAuth === '1';

  const syncNavbar = () => {
    navbar?.classList.toggle('is-scrolled', window.scrollY > 18);
  };

  syncNavbar();
  window.addEventListener('scroll', syncNavbar, { passive: true });

  document.querySelectorAll('a[href^="#"]').forEach((link) => {
    link.addEventListener('click', (event) => {
      const target = document.querySelector(link.getAttribute('href'));
      if (!target) return;
      event.preventDefault();
      target.scrollIntoView({ behavior: 'smooth', block: 'start' });
    });
  });

  document.querySelectorAll('[data-auto-modal]').forEach((node) => {
    const modal = document.querySelector(node.dataset.autoModal);
    if (modal && window.bootstrap) {
      bootstrap.Modal.getOrCreateInstance(modal).show();
    }
  });

  registerAppServiceWorker(appBase);
  setupInstallButtons(appBase);

  if (adminIsAuthenticated) {
    setupAdminInstall(appBase);
    setupAdminNotifications(appBase);
  }
});

async function registerAppServiceWorker(appBase) {
  if (!('serviceWorker' in navigator)) {
    return null;
  }

  try {
    return await navigator.serviceWorker.register(`${appBase}/sw.js`, { scope: `${appBase}/` });
  } catch (error) {
    return null;
  }
}

function setupAdminNotifications(appBase) {
  const storageKey = 'tata-cece-last-order-id';
  let lastOrderId = Number(localStorage.getItem(storageKey) || 0);

  const button = document.createElement('button');
  button.type = 'button';
  button.className = 'btn btn-brand admin-notification-btn';
  button.innerHTML = '<i class="bi bi-bell"></i> Activer notifications';

  const testButton = document.createElement('button');
  testButton.type = 'button';
  testButton.className = 'btn btn-outline-brand admin-notification-test-btn';
  testButton.innerHTML = '<i class="bi bi-bell-fill"></i> Tester';

  const status = document.createElement('div');
  status.className = 'admin-notification-status';
  status.setAttribute('role', 'status');

  const topbar = document.querySelector('.admin-topbar');
  if (topbar) {
    topbar.appendChild(button);
    topbar.appendChild(testButton);
    topbar.insertAdjacentElement('afterend', status);
  }

  button.addEventListener('click', async () => {
    updateNotificationStatus(status, 'Verification des prerequis Android...', 'info');

    if (!window.isSecureContext) {
      updateNotificationStatus(status, 'HTTPS absent : Android bloque les notifications sur HTTP.', 'danger');
      showToast('Active HTTPS sur le domaine pour autoriser les notifications Android.', false);
      return;
    }

    const registration = await registerAppServiceWorker(appBase);
    if (!registration) {
      updateNotificationStatus(status, 'Service worker introuvable. Verifie que /sw.js existe a la racine.', 'danger');
      showToast('Service worker non installe. Verifie que sw.js est bien en ligne.', false);
      return;
    }

    if (!('Notification' in window)) {
      updateNotificationStatus(status, 'Ce navigateur ne supporte pas les notifications web.', 'danger');
      showToast('Notifications non supportees par ce navigateur.', false);
      return;
    }

    await warmAdminSound();
    const permission = await Notification.requestPermission();
    if (permission === 'granted') {
      button.innerHTML = '<i class="bi bi-bell-fill"></i> Notifications actives';
      updateNotificationStatus(status, 'Notifications actives. Le bouton Tester doit afficher une notification.', 'success');
      showToast('Notifications admin activees.', true);
      return;
    }

    if (permission === 'denied') {
      updateNotificationStatus(status, 'Permission bloquee par Android. Parametres Chrome > Parametres du site > Notifications.', 'danger');
      showToast('Permission bloquee. Autorise les notifications dans les parametres du site Android.', false);
      return;
    }

    updateNotificationStatus(status, 'Permission non accordee. Relance la demande depuis Chrome.', 'warning');
    showToast('Permission non accordee.', false);
  });

  const notify = async (order) => {
    const title = `Nouvelle commande #${order.id}`;
    const body = `${order.client_nom} - ${order.total}`;
    const url = `${appBase}/admin/commandes`;

    showToast(`${title} : ${body}`, true);

    if (!('Notification' in window) || Notification.permission !== 'granted') {
      return;
    }

    if ('serviceWorker' in navigator) {
      const registration = await navigator.serviceWorker.ready;
      registration.showNotification(title, {
        body,
        icon: `${appBase}/public/assets/images/logo-192.png`,
        badge: `${appBase}/public/assets/images/logo-192.png`,
        tag: `commande-${order.id}`,
        data: { url },
        requireInteraction: true,
      });
      return;
    }

    const notification = new Notification(title, {
      body,
      icon: `${appBase}/public/assets/images/logo-192.png`,
    });
    notification.onclick = () => window.location.href = url;
  };

  testButton.addEventListener('click', async () => {
    await warmAdminSound();
    await notify({
      id: 'TEST',
      client_nom: 'Commande test',
      total: '1 000 FCFA',
    });
    showAdminInternalAlert('Notification test', 'Si Android bloque la notification systeme, cette alerte interne reste visible.');
  });

  const poll = async () => {
    try {
      const response = await fetch(`${appBase}/admin/notifications?since=${lastOrderId}`, {
        headers: { 'Accept': 'application/json' },
        cache: 'no-store',
      });

      if (!response.ok) return;
      const data = await response.json();
      if (!data.success) return;

      if (lastOrderId === 0) {
        lastOrderId = Number(data.latest_id || 0);
        localStorage.setItem(storageKey, String(lastOrderId));
        return;
      }

      for (const order of data.orders || []) {
        playAdminSound();
        showAdminInternalAlert(`Nouvelle commande #${order.id}`, `${order.client_nom} - ${order.total}`);
        await notify(order);
      }

      if (Number(data.latest_id || 0) > lastOrderId) {
        lastOrderId = Number(data.latest_id);
        localStorage.setItem(storageKey, String(lastOrderId));
      }
    } catch (error) {
      // Polling silencieux pour ne pas gener l'administration si le reseau coupe.
    }
  };

  poll();
  window.setInterval(poll, 12000);
}

function updateNotificationStatus(element, message, type = 'info') {
  if (!element) return;
  element.className = `admin-notification-status ${type}`;
  element.textContent = message;
}

async function warmAdminSound() {
  try {
    const AudioContextClass = window.AudioContext || window.webkitAudioContext;
    if (!AudioContextClass) return;
    adminAudioContext = adminAudioContext || new AudioContextClass();
    if (adminAudioContext.state === 'suspended') {
      await adminAudioContext.resume();
    }
  } catch (error) {
    // Son optionnel.
  }
}

function playAdminSound() {
  try {
    const AudioContextClass = window.AudioContext || window.webkitAudioContext;
    adminAudioContext = adminAudioContext || new AudioContextClass();
    const oscillator = adminAudioContext.createOscillator();
    const gain = adminAudioContext.createGain();
    oscillator.type = 'sine';
    oscillator.frequency.setValueAtTime(880, adminAudioContext.currentTime);
    gain.gain.setValueAtTime(0.001, adminAudioContext.currentTime);
    gain.gain.exponentialRampToValueAtTime(0.18, adminAudioContext.currentTime + 0.03);
    gain.gain.exponentialRampToValueAtTime(0.001, adminAudioContext.currentTime + 0.45);
    oscillator.connect(gain);
    gain.connect(adminAudioContext.destination);
    oscillator.start();
    oscillator.stop(adminAudioContext.currentTime + 0.48);
  } catch (error) {
    // Son optionnel.
  }
}

function showAdminInternalAlert(title, message) {
  const alert = document.createElement('div');
  alert.className = 'admin-live-alert';
  alert.innerHTML = `
    <strong>${title}</strong>
    <span>${message}</span>
    <a href="${document.body.dataset.appBase || ''}/admin/commandes">Voir</a>
  `;
  document.body.appendChild(alert);
  window.setTimeout(() => alert.remove(), 12000);
}

function setupAdminInstall(appBase) {
  const topbar = document.querySelector('.admin-topbar');
  if (!topbar) return;

  const button = document.createElement('button');
  button.type = 'button';
  button.className = 'btn btn-outline-brand admin-install-btn';
  button.dataset.installAdminApp = '1';
  button.innerHTML = '<i class="bi bi-phone"></i> Installer admin';
  topbar.appendChild(button);
  setupInstallButtons(appBase);
}

function setupInstallButtons(appBase) {
  document.querySelectorAll('[data-install-admin-app]').forEach((button) => {
    if (button.dataset.installReady === '1') return;
    button.dataset.installReady = '1';
    button.hidden = false;

    button.addEventListener('click', async () => {
      if (!window.isSecureContext) {
        showToast('Utilise HTTPS pour ajouter l admin a l ecran d accueil.', false);
        return;
      }

      await registerAppServiceWorker(appBase);

      if (!deferredInstallPrompt) {
        showToast('Ouvre le menu Chrome puis Ajouter a l ecran d accueil.', false);
        return;
      }

      deferredInstallPrompt.prompt();
      const result = await deferredInstallPrompt.userChoice;
      if (result.outcome === 'accepted') {
        showToast('Installation en cours.', true);
      }
      deferredInstallPrompt = null;
      button.hidden = true;
    });
  });
}
