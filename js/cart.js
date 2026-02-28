const Cart = {
    getCart() {
        const cart = localStorage.getItem('ardcom-cart');
        return cart ? JSON.parse(cart) : [];
    },

    saveCart(cart) {
        localStorage.setItem('ardcom-cart', JSON.stringify(cart));
    },

    addItem(product) {
        const cart = this.getCart();
        const existing = cart.find(item => item.title === product.title);

        if (existing) {
            existing.quantity += 1;
        } else {
            cart.push({
                title: product.title,
                price: product.price,
                quantity: 1
            });
        }
        this.saveCart(cart);
    },

    removeItem(index) {
        const cart = this.getCart();
        cart.splice(index, 1);
        this.saveCart(cart);
    },

    getTotal() {
        return this.getCart().reduce((sum, item) => sum + (item.price * item.quantity), 0);
    },

    clear() {
        localStorage.removeItem('ardcom-cart');
    }
};

document.addEventListener('DOMContentLoaded', function() {
    const cartButtons = document.querySelectorAll('.cart-btn');

    cartButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            const component = this.closest('.component');
            const title = component.querySelector('.component-title').textContent;
            const discountedPrice = component.querySelector('.discounted-price');
            const price = parseFloat(discountedPrice ? discountedPrice.textContent : component.querySelector('.price').textContent);

            Cart.addItem({ title, price });
            
            this.textContent = '✓';
            setTimeout(() => {
                this.textContent = '🛒';
            }, 1500);

            alert(`${title} added to cart!`);
        });
    });
});
