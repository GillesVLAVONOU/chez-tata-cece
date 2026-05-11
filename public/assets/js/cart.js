const csrfToken = document.body?.dataset.csrf || '';

function showToast(message, success = true) {
  const toastElement = document.getElementById('appToast');
  if (!toastElement || !window.bootstrap) return;

  toastElement.querySelector('[data-toast-message]').textContent = message;
  const icon = toastElement.querySelector('i');
  icon.className = `bi ${success ? 'bi-check-circle-fill text-success' : 'bi-exclamation-circle-fill text-danger'}`;
  bootstrap.Toast.getOrCreateInstance(toastElement, { delay: 2600 }).show();
}

async function postCart(action, payload) {
  const body = new URLSearchParams(payload);
  body.append('_csrf', csrfToken);

  const response = await fetch(`index.php?page=cart&action=${action}`, {
    method: 'POST',
    headers: {
      'Content-Type': 'application/x-www-form-urlencoded',
      'X-CSRF-Token': csrfToken,
    },
    body,
  });

  return response.json();
}

function syncCartUi(cart) {
  document.querySelectorAll('[data-cart-count]').forEach((node) => {
    node.textContent = cart.count;
  });

  document.querySelectorAll('[data-cart-total]').forEach((node) => {
    node.textContent = cart.total_formatted;
  });

  cart.items.forEach((item) => {
    const line = document.querySelector(`[data-line-total="${item.id}"]`);
    if (line) line.textContent = item.sous_total_formatted;

    const input = document.querySelector(`[data-qty-input][data-plat-id="${item.id}"]`);
    if (input) input.value = item.quantite;
  });

  document.querySelectorAll('[data-cart-row]').forEach((row) => {
    const id = Number(row.dataset.cartRow);
    if (!cart.items.some((item) => item.id === id)) {
      row.remove();
    }
  });

  if (cart.count === 0 && document.querySelector('[data-cart-list]')) {
    window.location.reload();
  }
}

document.addEventListener('click', async (event) => {
  const addButton = event.target.closest('.add-to-cart');
  const minusButton = event.target.closest('[data-qty-minus]');
  const plusButton = event.target.closest('[data-qty-plus]');
  const removeButton = event.target.closest('[data-remove-item]');

  try {
    if (addButton) {
      addButton.classList.add('is-loading');
      const data = await postCart('add', { plat_id: addButton.dataset.platId, quantity: 1 });
      showToast(data.message, data.success);
      if (data.success) syncCartUi(data.cart);
      addButton.classList.remove('is-loading');
    }

    if (minusButton || plusButton) {
      const button = minusButton || plusButton;
      const input = document.querySelector(`[data-qty-input][data-plat-id="${button.dataset.platId}"]`);
      const current = Number(input?.value || 1);
      const quantity = minusButton ? current - 1 : current + 1;
      const data = await postCart('update', { plat_id: button.dataset.platId, quantity });
      if (data.success) syncCartUi(data.cart);
    }

    if (removeButton && confirm('Retirer cet article du panier ?')) {
      const data = await postCart('remove', { plat_id: removeButton.dataset.platId });
      showToast(data.message, data.success);
      if (data.success) syncCartUi(data.cart);
    }
  } catch (error) {
    showToast('Impossible de mettre a jour le panier.', false);
  }
});

document.addEventListener('change', async (event) => {
  const input = event.target.closest('[data-qty-input]');
  if (!input) return;

  try {
    const quantity = Math.max(1, Math.min(20, Number(input.value || 1)));
    const data = await postCart('update', { plat_id: input.dataset.platId, quantity });
    if (data.success) syncCartUi(data.cart);
  } catch (error) {
    showToast('Quantite non mise a jour.', false);
  }
});
