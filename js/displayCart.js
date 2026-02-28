function displayCart() {
    const cart = Cart.getCart();
    const container = document.getElementById('cart-items');
    const emptyMsg = document.getElementById('empty-message');
    const summary = document.getElementById('cart-summary');

    container.innerHTML = '';

    if (cart.length === 0) {
        emptyMsg.style.display = 'block';
        summary.style.display = 'none';
        return;
    }

    emptyMsg.style.display = 'none';
    summary.style.display = 'block';

    cart.forEach((item, index) => {
        const itemTotal = (item.price * item.quantity).toFixed(2);
        const itemDiv = document.createElement('div');
        itemDiv.className = 'cart-item';
        itemDiv.innerHTML = `
            <div class="item-info">
                <strong>${item.title}</strong><br>
                <span class="item-price">€${item.price.toFixed(2)}</span> × ${item.quantity}
            </div>
            <div class="item-total">€${itemTotal}</div>
            <button type="button" class="remove-btn" onclick="removeFromCart(${index})">✕</button>
        `;
        container.appendChild(itemDiv);
    });

    document.getElementById('total').textContent = Cart.getTotal().toFixed(2);
}