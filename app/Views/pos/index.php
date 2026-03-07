<?= $this->extend('layouts/pos') ?>
<?= $this->section('content') ?>

<div class="row g-3">
  <div class="col-lg-7">
    <div class="card card-soft">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-2">
          <div class="fw-semibold">Product Search</div>
          <div class="text-muted small">Fast search • Enter/Keyboard friendly</div>
        </div>

        <input
          id="pos_q"
          class="form-control pos-search"
          placeholder="Search by name / SKU / barcode..."
          oninput="posSearch()"
          autofocus
        >

        <div id="pos_results" class="list-group mt-3"></div>
      </div>
    </div>
  </div>

  <div class="col-lg-5">
    <div class="card card-soft">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-2">
          <div class="fw-semibold">Cart</div>
          <button type="button" class="btn btn-outline-danger btn-sm" onclick="cancelSale()">
            <i class="bi bi-x-circle me-1"></i>Cancel
          </button>
        </div>

        <div class="table-responsive">
          <table class="table table-sm align-middle">
            <thead class="table-light">
              <tr>
                <th>Item</th>
                <th class="text-end">Qty</th>
                <th class="text-end">Total</th>
                <th></th>
              </tr>
            </thead>
            <tbody id="cart_body">
              <?php if (empty($cart)): ?>
                <tr>
                  <td colspan="4" class="text-muted">Cart is empty</td>
                </tr>
              <?php else: ?>
                <?php foreach ($cart as $c): ?>
                  <tr data-pid="<?= (int) $c['product_id'] ?>">
                    <td>
                      <div class="fw-semibold"><?= esc($c['name']) ?></div>
                      <div class="text-muted small">
                        <?= esc($c['sku']) ?> • <?= esc($settings['currency'] ?? 'USD') ?> <?= number_format((float) $c['price'], 2) ?>
                      </div>
                    </td>
                    <td class="text-end" style="width:100px;">
                      <input
                        class="form-control form-control-sm text-end"
                        type="number"
                        min="0"
                        value="<?= (int) $c['qty'] ?>"
                        onchange="updateQty(<?= (int) $c['product_id'] ?>, this.value)"
                      >
                    </td>
                    <td class="text-end fw-semibold">
                      <?= esc($settings['currency'] ?? 'USD') ?> <?= number_format(((float) $c['price'] * (int) $c['qty']), 2) ?>
                    </td>
                    <td class="text-end">
                      <button
                        type="button"
                        class="btn btn-outline-secondary btn-sm"
                        onclick="removeItem(<?= (int) $c['product_id'] ?>)"
                      >
                        <i class="bi bi-trash"></i>
                      </button>
                    </td>
                  </tr>
                <?php endforeach; ?>
              <?php endif; ?>
            </tbody>
          </table>
        </div>

        <hr>

        <div class="d-flex justify-content-between">
          <div class="text-muted">Subtotal</div>
          <div class="fw-semibold" id="subtotal_txt">
            <?= esc($settings['currency'] ?? 'USD') ?> <?= number_format((float) $subtotal, 2) ?>
          </div>
        </div>

        <div class="d-flex justify-content-between mt-1">
          <div class="text-muted">Items</div>
          <div class="fw-semibold" id="qty_txt"><?= (int) $totalQty ?></div>
        </div>

        <div class="mt-3">
          <label for="payment_method" class="form-label fw-semibold">Payment Method</label>
          <select id="payment_method" class="form-select">
            <option value="CASH">Cash</option>
            <option value="CARD">Card</option>
            <option value="MOBILE_MONEY">Mobile Money</option>
            <option value="OTHER">Other</option>
          </select>
        </div>

        <button type="button" class="btn btn-primary w-100 mt-3" onclick="checkout()">
          <i class="bi bi-check2-circle me-1"></i> Checkout
        </button>

        <div id="pos_msg" class="small text-muted mt-2"></div>
      </div>
    </div>
  </div>
</div>

<script>
let CSRF_NAME = "<?= csrf_token() ?>";
let CSRF_HASH = "<?= csrf_hash() ?>";
const POS_CURRENCY = "<?= esc($settings['currency'] ?? 'USD') ?>";

async function posSearch() {
  const q = document.getElementById('pos_q').value.trim();
  const box = document.getElementById('pos_results');

  if (!q) {
    box.innerHTML = '';
    return;
  }

  try {
    const res = await fetch("<?= site_url('pos/search') ?>?q=" + encodeURIComponent(q), {
      headers: {
        'X-Requested-With': 'XMLHttpRequest',
        'Accept': 'application/json'
      }
    });

    const rows = await res.json();

    if (!Array.isArray(rows) || rows.length === 0) {
      box.innerHTML = `<div class="text-muted small p-2">No results</div>`;
      return;
    }

    box.innerHTML = rows.map(r => `
      <button
        type="button"
        class="list-group-item list-group-item-action d-flex justify-content-between align-items-center"
        onclick="addItem(${Number(r.id)})"
      >
        <div>
          <div class="fw-semibold">${escapeHtml(r.name)}</div>
          <div class="text-muted small">${escapeHtml(r.sku)} • Stock: ${Number(r.stock_qty ?? 0)}</div>
        </div>
        <div class="fw-bold">${POS_CURRENCY} ${Number(r.price ?? 0).toFixed(2)}</div>
      </button>
    `).join('');
  } catch (error) {
    console.error(error);
    box.innerHTML = `<div class="text-danger small p-2">Search failed</div>`;
    showMsg('Search failed.');
  }
}

async function postPos(url, payload = {}) {
  const fd = new FormData();

  Object.keys(payload).forEach(key => {
    fd.append(key, payload[key]);
  });

  fd.append(CSRF_NAME, CSRF_HASH);

  const res = await fetch(url, {
    method: 'POST',
    body: fd,
    headers: {
      'X-Requested-With': 'XMLHttpRequest',
      'Accept': 'application/json'
    }
  });

  const text = await res.text();
  let data = null;

  try {
    data = JSON.parse(text);
  } catch (e) {
    console.error('Non-JSON response:', text);
    throw new Error('Server did not return JSON. Check route, auth, or CSRF.');
  }

  if (data?.csrfHash) {
    CSRF_HASH = data.csrfHash;
  }

  if (!res.ok || !data.ok) {
    throw new Error(data?.message || 'Request failed.');
  }

  return data;
}

async function addItem(productId) {
  try {
    showMsg('Adding item...');

    const data = await postPos("<?= site_url('pos/cart/add') ?>", {
      product_id: productId,
      qty: 1
    });

    showMsg(data.message || 'Item added.');
    refreshCartFromApi(data);
  } catch (error) {
    console.error('addItem error:', error);
    showMsg(error.message || 'Failed to add item.');
  }
}

async function updateQty(productId, qty) {
  qty = parseInt(qty, 10);

  if (isNaN(qty) || qty < 0) {
    showMsg('Invalid quantity.');
    return;
  }

  try {
    const data = await postPos("<?= site_url('pos/cart/update') ?>", {
      product_id: productId,
      qty: qty
    });

    showMsg(data.message || 'Cart updated.');
    refreshCartFromApi(data);
  } catch (error) {
    console.error('updateQty error:', error);
    showMsg(error.message || 'Failed to update quantity.');
  }
}

async function removeItem(productId) {
  try {
    const data = await postPos("<?= site_url('pos/cart/remove') ?>", {
      product_id: productId
    });

    showMsg(data.message || 'Item removed.');
    refreshCartFromApi(data);
  } catch (error) {
    console.error('removeItem error:', error);
    showMsg(error.message || 'Failed to remove item.');
  }
}

function refreshCartFromApi(data) {
  const body = document.getElementById('cart_body');
  const cart = Array.isArray(data.cart) ? data.cart : [];
  const subtotal = Number(data.subtotal ?? 0);
  const totalQty = Number(data.totalQty ?? 0);

  if (cart.length === 0) {
    body.innerHTML = `<tr><td colspan="4" class="text-muted">Cart is empty</td></tr>`;
  } else {
    body.innerHTML = cart.map(i => `
      <tr data-pid="${Number(i.product_id)}">
        <td>
          <div class="fw-semibold">${escapeHtml(i.name)}</div>
          <div class="text-muted small">
            ${escapeHtml(i.sku)} • ${POS_CURRENCY} ${Number(i.price ?? 0).toFixed(2)}
          </div>
        </td>
        <td class="text-end" style="width:100px;">
          <input
            class="form-control form-control-sm text-end"
            type="number"
            min="0"
            value="${Number(i.qty ?? 0)}"
            onchange="updateQty(${Number(i.product_id)}, this.value)"
          >
        </td>
        <td class="text-end fw-semibold">
          ${POS_CURRENCY} ${(Number(i.price ?? 0) * Number(i.qty ?? 0)).toFixed(2)}
        </td>
        <td class="text-end">
          <button
            type="button"
            class="btn btn-outline-secondary btn-sm"
            onclick="removeItem(${Number(i.product_id)})"
          >
            <i class="bi bi-trash"></i>
          </button>
        </td>
      </tr>
    `).join('');
  }

  document.getElementById('subtotal_txt').innerText = `${POS_CURRENCY} ${subtotal.toFixed(2)}`;
  document.getElementById('qty_txt').innerText = totalQty;
}

function showMsg(txt) {
  document.getElementById('pos_msg').innerText = txt || '';
}

function escapeHtml(str) {
  return String(str ?? '').replace(/[&<>"']/g, function (s) {
    return {
      '&': '&amp;',
      '<': '&lt;',
      '>': '&gt;',
      '"': '&quot;',
      "'": '&#39;'
    }[s];
  });
}

function cancelSale() {
  window.location.href = "<?= site_url('pos/cancel') ?>";
}

function checkout() {
  const pm = document.getElementById('payment_method').value;

  const form = document.createElement('form');
  form.method = 'POST';
  form.action = "<?= site_url('pos/checkout') ?>";

  const csrf = document.createElement('input');
  csrf.type = 'hidden';
  csrf.name = CSRF_NAME;
  csrf.value = CSRF_HASH;

  const pay = document.createElement('input');
  pay.type = 'hidden';
  pay.name = 'payment_method';
  pay.value = pm;

  form.appendChild(csrf);
  form.appendChild(pay);
  document.body.appendChild(form);
  form.submit();
}
</script>

<?= $this->endSection() ?>