const STORAGE_KEY = 'zarinCart';
const catalog = readCatalog();
const search = document.querySelector('[data-product-search]');
const sortSelect = document.querySelector('[data-sort]');
const productGrid = document.querySelector('[data-product-grid]');
const cartItems = document.querySelector('[data-cart-items]');

let toastTimer;

function readCatalog() {
    const node = document.querySelector('[data-catalog]');

    return node ? JSON.parse(node.textContent) : {};
}

function readCart() {
    try {
        return JSON.parse(localStorage.getItem(STORAGE_KEY)) || {};
    } catch {
        return {};
    }
}

function saveCart(cart) {
    try {
        localStorage.setItem(STORAGE_KEY, JSON.stringify(cart));
    } catch {
        return;
    }

    updateCartBadge();
}

function formatNumber(value) {
    return new Intl.NumberFormat('fa-IR').format(value);
}

function escapeHtml(value) {
    const div = document.createElement('div');
    div.textContent = value;

    return div.innerHTML;
}

function showToast(message) {
    const toast = document.querySelector('[data-toast]');

    if (!toast) {
        return;
    }

    toast.textContent = message;
    toast.classList.add('show');

    clearTimeout(toastTimer);
    toastTimer = setTimeout(() => toast.classList.remove('show'), 2600);
}

function updateCartBadge() {
    const count = Object.values(readCart()).reduce((sum, qty) => sum + qty, 0);

    document.querySelectorAll('[data-cart-count]').forEach((badge) => {
        badge.textContent = formatNumber(count);
    });
}

function addToCart(id) {
    const cart = readCart();
    cart[id] = (cart[id] || 0) + 1;

    saveCart(cart);
    showToast('محصول به سبد خرید اضافه شد.');
}

function changeQuantity(id, delta) {
    const cart = readCart();
    cart[id] = (cart[id] || 0) + delta;

    if (cart[id] <= 0) {
        delete cart[id];
    }

    saveCart(cart);
    renderCart();
}

function removeFromCart(id) {
    const cart = readCart();
    delete cart[id];

    saveCart(cart);
    renderCart();
    showToast('محصول حذف شد.');
}

function toggleFavorite(button) {
    const active = button.classList.toggle('is-favorite');

    button.textContent = active ? '♥' : '♡';
    showToast(active ? 'به علاقه‌مندی‌ها اضافه شد.' : 'از علاقه‌مندی‌ها حذف شد.');
}

function renderCart() {
    if (!cartItems) {
        return;
    }

    const cart = readCart();
    const entries = Object.entries(cart).filter(([id, qty]) => catalog[id] && qty > 0);

    if (entries.length === 0) {
        cartItems.innerHTML = `
            <div class="cart-empty">
                <span>♧</span>
                <h2>سبد خریدت هنوز خالی است.</h2>
                <p>وقتشه یک انتخاب درخشان داشته باشی.</p>
                <a class="btn btn-dark" href="products.php">رفتن به فروشگاه ←</a>
            </div>`;
    } else {
        cartItems.innerHTML = entries.map(([id, qty]) => {
            const product = catalog[id];

            return `
                <article class="cart-row">
                    <img src="${escapeHtml(product.image)}" alt="">
                    <div>
                        <b>${escapeHtml(product.name)}</b>
                        <small>طلای ۱۸ عیار</small>
                        <strong>${formatNumber(product.price)} تومان</strong>
                    </div>
                    <div class="qty">
                        <button type="button" data-qty="${id}" data-delta="-1" aria-label="کم کردن">−</button>
                        <b>${formatNumber(qty)}</b>
                        <button type="button" data-qty="${id}" data-delta="1" aria-label="اضافه کردن">＋</button>
                    </div>
                    <button type="button" class="remove-item" data-remove="${id}">حذف</button>
                </article>`;
        }).join('');
    }

    const count = entries.reduce((sum, [, qty]) => sum + qty, 0);
    const total = entries.reduce((sum, [id, qty]) => sum + catalog[id].price * qty, 0);

    document.querySelector('[data-cart-total-count]').textContent = formatNumber(count);
    document.querySelector('[data-cart-total]').textContent = `${formatNumber(total)} تومان`;
}

function filterProducts() {
    const query = search.value.trim().toLocaleLowerCase('fa');
    const cards = document.querySelectorAll('[data-product-card]');
    let visible = 0;

    cards.forEach((card) => {
        const match = card.dataset.name.toLocaleLowerCase('fa').includes(query);

        card.hidden = !match;
        visible += match ? 1 : 0;
    });

    document.querySelector('[data-empty]').hidden = visible > 0;
}

function sortProducts(order) {
    const cards = [...productGrid.querySelectorAll('[data-product-card]')];

    cards.sort((a, b) => {
        if (order === 'low') {
            return a.dataset.price - b.dataset.price;
        }

        if (order === 'high') {
            return b.dataset.price - a.dataset.price;
        }

        return a.dataset.position - b.dataset.position;
    });

    productGrid.append(...cards);
}

document.addEventListener('click', (event) => {
    const target = event.target;
    const addButton = target.closest('[data-add-cart]');
    const favoriteButton = target.closest('[data-favorite]');
    const menuButton = target.closest('[data-menu-toggle]');
    const quantityButton = target.closest('[data-qty]');
    const removeButton = target.closest('[data-remove]');

    if (addButton) {
        addToCart(addButton.dataset.addCart);
    } else if (favoriteButton) {
        toggleFavorite(favoriteButton);
    } else if (menuButton) {
        document.querySelector('[data-nav]').classList.toggle('nav-open');
    } else if (quantityButton) {
        changeQuantity(quantityButton.dataset.qty, Number(quantityButton.dataset.delta));
    } else if (removeButton) {
        removeFromCart(removeButton.dataset.remove);
    } else if (target.closest('[data-checkout]')) {
        showToast('پرداخت در نسخه نمایشی فعال نیست.');
    }
});

document.querySelectorAll('[data-demo-form]').forEach((form) => {
    form.addEventListener('submit', (event) => {
        event.preventDefault();
        showToast('ممنون! این بخش در نسخه نمایشی ثبت شد.');
        form.reset();
    });
});

if (productGrid) {
    productGrid.querySelectorAll('[data-product-card]').forEach((card, index) => {
        card.dataset.position = index;
    });

    search.addEventListener('input', filterProducts);
    sortSelect.addEventListener('change', (event) => sortProducts(event.target.value));
}

updateCartBadge();
renderCart();
