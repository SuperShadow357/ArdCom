document.addEventListener('DOMContentLoaded', function() {
    displayCart();

    document.getElementById('order-form').addEventListener('submit', async function(e) {
        e.preventDefault();

        const cart = Cart.getCart();
        if (cart.length === 0) {
            alert('Your cart is empty!');
            return;
        }

        try {
            const response = await fetch('process-order.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    items: cart,
                    total: Cart.getTotal()
                })
            });

            const data = await response.json();

            if (data.success) {
                alert(`Order confirmed! Order ID: ${data.orderId}`);
                Cart.clear();
                window.location.href = 'index.php?page=home';
            } else {
                alert('Error: something went wrong while processing your order. Please try again.');
            }
        } catch (error) {
            alert('Error processing order: you don\'t have an account or you are not logged in.');
        }
    });
});