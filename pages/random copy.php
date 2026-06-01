<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Purr'Coffee - Menu</title>
    <style>
        :root {
            --primary: #6F4E37;
            --secondary: #C4A484;
            --accent: #D2B48C;
            --light: #F5F5DC;
            --dark: #3E2723;
            --cat-theme: #FFD700;
            --text-dark: #333;
            --text-light: #777;
        }
        
        body {
            font-family: 'Nunito Sans', sans-serif;
            background-color: var(--light);
            color: var(--text-dark);
            margin: 0;
            padding: 0;
            display: grid;
            grid-template-columns: 2fr 1fr;
            min-height: 100vh;
        }
        
        .menu-section {
            padding: 2rem;
        }
        
        .cart-section {
            background-color: white;
            padding: 2rem;
            box-shadow: -5px 0 15px rgba(0,0,0,0.1);
        }
        
        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }
        
        h1 {
            color: var(--primary);
            font-size: 2.5rem;
            margin: 0;
            font-weight: 800;
            letter-spacing: 1px;
        }
        
        h1 span {
            color: var(--cat-theme);
        }
        
        h2 {
            color: var(--primary);
            font-size: 1.8rem;
            margin-top: 0;
            border-bottom: 2px solid var(--accent);
            padding-bottom: 0.5rem;
            display: inline-block;
        }
        
        .logout-btn {
            background: none;
            border: none;
            color: var(--text-light);
            font-size: 1rem;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .logout-btn:hover {
            color: var(--primary);
        }
        
        .menu-items {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 1.5rem;
        }
        
        .menu-item {
            background-color: white;
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: 0 3px 10px rgba(0,0,0,0.08);
        }
        
        .item-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 0.5rem;
        }
        
        .item-name {
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--primary);
            margin: 0;
        }
        
        .item-price {
            font-size: 1.2rem;
            font-weight: 700;
            color: var(--dark);
        }
        
        .item-desc {
            color: var(--text-light);
            margin: 0.5rem 0 1.5rem 0;
            line-height: 1.5;
        }
        
        .size-options {
            display: flex;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }
        
        .size-btn {
            background-color: var(--light);
            border: 1px solid var(--accent);
            border-radius: 20px;
            padding: 0.5rem 1.2rem;
            font-size: 0.9rem;
            cursor: pointer;
            transition: all 0.2s;
        }
        
        .size-btn.active {
            background-color: var(--primary);
            color: white;
            border-color: var(--primary);
        }
        
        .add-to-cart {
            width: 100%;
            background-color: var(--cat-theme);
            color: var(--dark);
            border: none;
            border-radius: 8px;
            padding: 0.8rem;
            font-weight: 700;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.2s;
        }
        
        .add-to-cart:hover {
            background-color: #FFC800;
            transform: translateY(-2px);
        }
        
        .delivery-options {
            display: flex;
            gap: 1rem;
            margin-bottom: 2rem;
        }
        
        .delivery-option {
            background-color: var(--light);
            border: 1px solid var(--accent);
            border-radius: 20px;
            padding: 0.5rem 1.2rem;
            font-size: 0.9rem;
            cursor: pointer;
        }
        
        .delivery-option.active {
            background-color: var(--primary);
            color: white;
            border-color: var(--primary);
        }
        
        .cart-items {
            margin-bottom: 2rem;
        }
        
        .cart-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 0;
            border-bottom: 1px dashed var(--accent);
        }
        
        .cart-item-details {
            flex: 1;
        }
        
        .cart-item-name {
            font-weight: 600;
            margin: 0 0 0.3rem 0;
        }
        
        .cart-item-size {
            color: var(--text-light);
            font-size: 0.9rem;
            margin: 0;
        }
        
        .cart-item-price {
            font-weight: 700;
        }
        
        .cart-item-qty {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .qty-btn {
            background-color: var(--light);
            border: 1px solid var(--accent);
            border-radius: 50%;
            width: 25px;
            height: 25px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }
        
        .price-summary {
            margin-top: 2rem;
        }
        
        .price-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 0.5rem;
        }
        
        .total-row {
            font-weight: 700;
            font-size: 1.2rem;
            margin-top: 1rem;
            padding-top: 1rem;
            border-top: 2px solid var(--accent);
        }
        
        .checkout-btn {
            width: 100%;
            background-color: var(--primary);
            color: white;
            border: none;
            border-radius: 8px;
            padding: 1rem;
            font-weight: 700;
            font-size: 1.1rem;
            margin-top: 2rem;
            cursor: pointer;
            transition: all 0.2s;
        }
        
        .checkout-btn:hover {
            background-color: var(--dark);
            transform: translateY(-2px);
        }
        
        @media (max-width: 768px) {
            body {
                grid-template-columns: 1fr;
            }
            
            .cart-section {
                box-shadow: 0 -5px 15px rgba(0,0,0,0.1);
            }
        }
    </style>
</head>
<body>
    <main class="menu-section">
        <header>
            <h1>Purr'<span>Coffee</span></h1>
            <button class="logout-btn">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                    <path d="M10 12.5a.5.5 0 0 1-.5.5h-8a.5.5 0 0 1-.5-.5v-9a.5.5 0 0 1 .5-.5h8a.5.5 0 0 1 .5.5v2a.5.5 0 0 0 1 0v-2A1.5 1.5 0 0 0 9.5 2h-8A1.5 1.5 0 0 0 0 3.5v9A1.5 1.5 0 0 0 1.5 14h8a1.5 1.5 0 0 0 1.5-1.5v-2a.5.5 0 0 0-1 0v2z"/>
                    <path d="M15.854 8.354a.5.5 0 0 0 0-.708l-3-3a.5.5 0 0 0-.708.708L14.293 7.5H5.5a.5.5 0 0 0 0 1h8.793l-2.147 2.146a.5.5 0 0 0 .708.708l3-3z"/>
                </svg>
                Log out
            </button>
        </header>
        
        <h2>Coffee menu</h2>
        
        <div class="menu-items">
            <div class="menu-item">
                <div class="item-header">
                    <h3 class="item-name">Cappucino</h3>
                    <span class="item-price">$4.98</span>
                </div>
                <p class="item-desc">The combination of coffee, milk, and both sugar makes this dish more a delicious taste.</p>
                <div class="size-options">
                    <button class="size-btn active">Small</button>
                    <button class="size-btn">Large</button>
                </div>
                <button class="add-to-cart">Added to cart</button>
            </div>
            
            <div class="menu-item">
                <div class="item-header">
                    <h3 class="item-name">Coffee Latte</h3>
                    <span class="item-price">$5.98</span>
                </div>
                <p class="item-desc">This coffee latte or coffee latte is one of the popular types of milk coffee.</p>
                <div class="size-options">
                    <button class="size-btn active">Small</button>
                    <button class="size-btn">Large</button>
                </div>
                <button class="add-to-cart">Add to Cart</button>
            </div>
            
            <div class="menu-item">
                <div class="item-header">
                    <h3 class="item-name">Americano</h3>
                    <span class="item-price">$5.98</span>
                </div>
                <p class="item-desc">Americano coffee is espresso drinks combined with hot water.</p>
                <div class="size-options">
                    <button class="size-btn active">Small</button>
                    <button class="size-btn">Large</button>
                </div>
                <button class="add-to-cart">Add to Cart</button>
            </div>
            
            <div class="menu-item">
                <div class="item-header">
                    <h3 class="item-name">V60</h3>
                    <span class="item-price">$5.98</span>
                </div>
                <p class="item-desc">The V60 technique is one of the most used techniques by Bonista.</p>
                <div class="size-options">
                    <button class="size-btn active">Small</button>
                    <button class="size-btn">Large</button>
                </div>
                <button class="add-to-cart">Add to Cart</button>
            </div>
        </div>
    </main>
    
    <aside class="cart-section">
        <h2>Cart</h2>
        
        <div class="delivery-options">
            <button class="delivery-option active">Delivery</button>
            <button class="delivery-option">One in</button>
            <button class="delivery-option">Take away</button>
        </div>
        
        <div class="cart-items">
            <div class="cart-item">
                <div class="cart-item-details">
                    <h4 class="cart-item-name">Cappucino</h4>
                    <p class="cart-item-size">Small + 200g</p>
                </div>
                <div class="cart-item-qty">
                    <button class="qty-btn">-</button>
                    <span>3</span>
                    <button class="qty-btn">+</button>
                </div>
                <span class="cart-item-price">$14.94</span>
            </div>
            
            <div class="cart-item">
                <div class="cart-item-details">
                    <h4 class="cart-item-name">Coffee Latte</h4>
                    <p class="cart-item-size">Small + 200g</p>
                </div>
                <div class="cart-item-qty">
                    <button class="qty-btn">-</button>
                    <span>1</span>
                    <button class="qty-btn">+</button>
                </div>
                <span class="cart-item-price">$5.98</span>
            </div>
        </div>
        
        <div class="price-summary">
            <div class="price-row">
                <span>Items</span>
                <span>$20.92</span>
            </div>
            <div class="price-row">
                <span>Discounts</span>
                <span>-$3.00</span>
            </div>
            <div class="price-row total-row">
                <span>Total</span>
                <span>$17.92</span>
            </div>
        </div>
        
        <button class="checkout-btn">Checkout</button>
    </aside>
</body>
</html>