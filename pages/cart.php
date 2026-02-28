<script src="js/cart.js"></script>
<script src="js/displayCart.js"></script>
<script src="js/addEvent.js"></script>

<style>
    .cart-container {
        max-width: 800px;
        margin: 30px auto;
        padding: 20px;
        background: rgba(255, 255, 255, 0.9);
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
    }
    .cart-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 15px;
        border-bottom: 1px solid #ddd;
        font-family: cursive;
    }
    .item-info {
        flex-grow: 1;
    }
    .item-price {
        font-weight: bold;
        color: #000050;
    }
    .item-total {
        margin-right: 20px;
        font-weight: bold;
    }
    .remove-btn {
        background: #ff4444;
        color: white;
        border: none;
        padding: 8px 12px;
        border-radius: 5px;
        cursor: pointer;
        font-family: cursive;
        transition: all 0.5s ease;
    }
    .remove-btn:hover {
        background: #cc0000;
    }
    .cart-summary {
        margin-top: 20px;
        padding: 20px;
        background: rgba(200, 200, 200, 0.5);
        border-radius: 10px;
        text-align: right;
        font-family: cursive;
    }
    .total-price {
        font-size: 24px;
        font-weight: bold;
        color: #000050;
        margin: 15px 0;
    }
    .action-buttons {
        display: flex;
        gap: 10px;
        justify-content: center;
        margin-top: 20px;
    }
    .btn {
        padding: 12px 30px;
        font-size: 16px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        font-family: cursive;
        font-weight: bold;
    }
    .confirm-btn {
        background: #00aa00;
        color: white;
        transition: all 0.5s ease;
    }
    .confirm-btn:hover {
        background: #008800;
    }
    .back-btn {
        background: #0066cc;
        color: white;
        transition: all 0.5s ease;
    }
    .back-btn:hover {
        background: #0044aa;
    }
    .empty-cart {
        text-align: center;
        padding: 40px;
        font-family: cursive;
        color: #666;
    }
</style>

<div class="cart-container">
    <div id="cart-items"></div>
    <div id="empty-message" class="empty-cart" style="display:none;">
        <h2>Your cart is empty</h2>
        <p>Start adding products to your cart!</p>
    </div>

    <div id="cart-summary" style="display:none;">
        <div class="cart-summary">
            <p style="margin: 0; font-size: 18px;">Total:</p>
            <div class="total-price">€<span id="total">0.00</span></div>
        </div>

        <form id="order-form">
            <div class="action-buttons">
                <button type="button" class="btn back-btn" onclick="window.location.href='index.php?page=products'">Continue Shopping</button>
                <button type="submit" class="btn confirm-btn">Confirm Order</button>
            </div>
        </form>
    </div>
</div>

<script>
    displayCart();

    function removeFromCart(index) {
        Cart.removeItem(index);
        displayCart();
    }

    addEvent();
</script>
