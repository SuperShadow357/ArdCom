<script src="js/initProductSearch.js"></script>
<script src="js/cart.js"></script>

<div class="search">
    <input id="product-search" type="text" placeholder="Search products...">
    <button id="product-search-btn" type="button">🔍</button> 
</div>

<div class="categories">
        <button class="category-btn active" data-cat="all">All</button>
        <button class="category-btn" data-cat="boards">Boards</button>
        <button class="category-btn" data-cat="sensors">Sensors</button>
        <button class="category-btn" data-cat="accesories">Accesories</button>
    </div>

    <style>
        .categories{ 
            display:flex; 
            justify-content:center; 
            gap:10px; 
            margin:12px 0; 
        }

        .category-btn{ 
            padding:8px 12px; 
            border-radius:10px; 
            background:rgba(255, 255, 255, 0.5); 
            border:2px solid rgba(0,0,0,0.5); 
            cursor:pointer; 
            font-family: cursive; 
            box-shadow: 0 5px 5px rgba(0, 0, 0, 0.25);
            transition: all 0.5s ease;
        }

        .category-btn:hover{ 
            background: rgba(200, 200, 200, 0.5); 
        }

        .category-btn.active{ 
            background: rgba(0,0,80,0.8); color: #fff; 
        }
    </style>

    <div class="components">
        <div class="component" data-category="boards">
            <img src="images/ardunoUno.png" alt="Arduino UNO R4">
            <hr>
            <p class="component-title">Arduino UNO R4</p>
            <p>Rating: ⭐⭐⭐⭐⭐</p>
            <div class="price-container">
                <p class="price">30.00 €</p>
                <p class="discounted-price">27.00 €</p>
            </div>
            <button class="cart-btn">🛒</button>
        </div>

        <div class="component" data-category="accesories">
            <img src="images/buzzer.png" alt="Active Buzzer">
            <hr>
            <p class="component-title">Active Buzzer</p>
            <p>Rating: ⭐⭐⭐⭐</p>
            <div class="price-container">
                <p class="discounted-price">2.00 €</p>
            </div>
            <button class="cart-btn">🛒</button>
        </div>

        <div class="component" data-category="accesories">
            <img src="images/cable.png" alt="Arduino cable">
            <hr>
            <p class="component-title">Arduino USB Cable</p>
            <p>Rating: ⭐⭐⭐⭐</p>
            <div class="price-container">
                <p class="price">10.00 €</p>
                <p class="discounted-price">5.00 €</p>
            </div>
            <button class="cart-btn">🛒</button>
        </div>

        <div class="component" data-category="sensors">
            <img src="images/ultrasonic.png" alt="Ultrasonic sensor">
            <hr>
            <p class="component-title">Ultrasonic Sensor</p>
            <p>Rating: ⭐⭐⭐⭐</p>
            <div class="price-container">
                <p class="discounted-price">4.00 €</p>
            </div>
            <button class="cart-btn">🛒</button>
        </div>

        <div class="component" data-category="boards">
            <img src="images/microcontroler.png" alt="Microcontroller">
            <hr>
            <p class="component-title">Microcontroller</p>
            <p>Rating: ⭐⭐⭐⭐⭐</p>
            <div class="price-container">
                <p class="discounted-price">26.00 €</p>
            </div>
            <button class="cart-btn">🛒</button>
        </div>

    </div>
    <p id="no-results" style="display:none;text-align:center;margin:20px;color:rgb(0, 0, 0);font-family:cursive;">No products found</p>
</div>

<script>initProductSearch();</script>