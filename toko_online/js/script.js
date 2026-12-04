
let cart = JSON.parse(
    localStorage.getItem('nexaCart') || '[]'
);

function saveCart() {
    localStorage.setItem('nexaCart', JSON.stringify(cart));
}

function formatRupiah(number) {
    return 'Rp ' + number.toLocaleString('id-ID');
}

function addToCart(id, name, price) {

    let item = cart.find(p => p.id === id);

    if (item) {
        item.quantity++;
    } else {
        cart.push({
            id,
            name,
            price,
            quantity: 1
        });
    }

    updateCart();
    alert(name + ' berhasil ditambahkan!');
}

function updateCart() {

    let container = document.getElementById('cart-items');
    let total = 0;
    let count = 0;

    container.innerHTML = '';

    cart.forEach(item => {

        total += item.price * item.quantity;
        count += item.quantity;

        const row = document.createElement('div');
        row.className = 'cart-item';

        const info = document.createElement('div');

        const name = document.createElement('strong');
        name.textContent = item.name;

        const price = document.createElement('p');
        price.textContent =
            item.quantity + ' x ' + formatRupiah(item.price);

        info.append(name, price);

        const remove = document.createElement('button');
        remove.textContent = 'Hapus';
        remove.addEventListener('click', () => removeItem(item.id));

        row.append(info, remove);
        container.appendChild(row);

    });

    document.getElementById('cart-count').textContent = count;

    document.getElementById('cart-total').textContent =
        formatRupiah(total);

    saveCart();
}

function removeItem(id) {
    cart = cart.filter(item => item.id !== id);
    updateCart();
}

function toggleCart() {

    let cartBox = document.getElementById('cart');

    cartBox.style.display =
        cartBox.style.display === 'flex' ? 'none' : 'flex';
}

function checkout() {

    if (!cart.length) {
        alert('Keranjang masih kosong!');
        return;
    }

    saveCart();

    window.location.href = 'checkout.php';
}

function filterProducts() {

    let keyword = document.getElementById('search')
        .value.toLowerCase();

    document.querySelectorAll('.product-card').forEach(card => {

        let name = card.dataset.name.toLowerCase();

        card.style.display =
            name.includes(keyword) ? 'block' : 'none';

    });
}

function filterCategory(category) {

    document.querySelectorAll('.product-card').forEach(card => {

        let itemCategory = card.dataset.category;

        card.style.display =
            category === 'Semua' || itemCategory === category
                ? 'block' : 'none';

    });
}

document.addEventListener('DOMContentLoaded', updateCart);
