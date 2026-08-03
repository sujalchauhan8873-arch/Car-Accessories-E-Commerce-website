<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AutoGear - Car Accessories</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: #f8f9fa;
            color: #333;
            line-height: 1.6;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        
        header {
            background: linear-gradient(135deg, #1e3c72, #2a5298);
            color: white;
            padding: 20px 0;
            text-align: center;
            border-radius: 10px;
            margin-bottom: 30px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        
        .logo {
            font-size: 32px;
            font-weight: bold;
            margin-bottom: 10px;
        }
        
        .logo span {
            color: #ffd700;
        }
        
        .tagline {
            font-size: 16px;
            opacity: 0.9;
        }
        
        .nav-buttons {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-top: 20px;
        }
        
        .nav-btn {
            background: rgba(255,255,255,0.2);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .nav-btn:hover {
            background: rgba(255,255,255,0.3);
        }
        
        .page {
            display: none;
            animation: fadeIn 0.5s;
        }
        
        .active {
            display: block;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 25px;
            margin-top: 20px;
        }
        
        .product-card {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 8px rgba(0,0,0,0.05);
            transition: transform 0.3s, box-shadow 0.3s;
        }
        
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 12px rgba(0,0,0,0.1);
        }
        
        .product-image {
            height: 180px;
            background-color: #e9ecef;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            color: #6c757d;
        }
        
        .product-info {
            padding: 20px;
        }
        
        .product-name {
            font-weight: 600;
            font-size: 18px;
            margin-bottom: 10px;
        }
        
        .product-price {
            color: #1e3c72;
            font-weight: bold;
            font-size: 20px;
            margin-bottom: 15px;
        }
        
        .add-to-cart {
            background: #1e3c72;
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 5px;
            cursor: pointer;
            width: 100%;
            font-weight: 600;
            transition: background 0.3s;
        }
        
        .add-to-cart:hover {
            background: #2a5298;
        }
        
        .billing-container {
            display: flex;
            flex-wrap: wrap;
            gap: 30px;
        }
        
        .billing-form, .order-summary {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.05);
        }
        
        .billing-form {
            flex: 2;
        }
        
        .order-summary {
            flex: 1;
            position: sticky;
            top: 20px;
            height: fit-content;
        }
        
        h2 {
            color: #1e3c72;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #eaeaea;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #444;
        }
        
        input, select {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 16px;
            transition: all 0.3s;
        }
        
        input:focus, select:focus {
            outline: none;
            border-color: #2a5298;
            box-shadow: 0 0 0 3px rgba(42, 82, 152, 0.1);
        }
        
        .row {
            display: flex;
            gap: 15px;
        }
        
        .row .form-group {
            flex: 1;
        }
        
        .btn {
            background: linear-gradient(135deg, #1e3c72, #2a5298);
            color: white;
            border: none;
            padding: 15px 20px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 18px;
            font-weight: 600;
            width: 100%;
            margin-top: 10px;
            transition: all 0.3s;
        }
        
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        
        .order-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
            padding-bottom: 15px;
            border-bottom: 1px solid #eee;
        }
        
        .order-total {
            display: flex;
            justify-content: space-between;
            font-weight: bold;
            font-size: 20px;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 2px solid #eee;
            color: #1e3c72;
        }
        
        .payment-icons {
            display: flex;
            justify-content: space-between;
            margin-top: 20px;
        }
        
        .payment-icon {
            width: 60px;
            height: 40px;
            background: #f9f9f9;
            border: 1px solid #ddd;
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 14px;
            color: #555;
        }
        
        footer {
            text-align: center;
            margin-top: 40px;
            padding: 20px;
            background: #1e3c72;
            color: white;
            border-radius: 10px;
        }
        
        .summary-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
        }
        
        .summary-value {
            font-weight: 600;
        }
        
        .cart-items {
            margin-bottom: 20px;
        }
        
        .cart-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            padding-bottom: 15px;
            border-bottom: 1px solid #eee;
        }
        
        .cart-item-info {
            flex: 1;
        }
        
        .cart-item-name {
            font-weight: 600;
        }
        
        .cart-item-price {
            color: #1e3c72;
            font-weight: bold;
        }
        
        .cart-item-quantity {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .quantity-btn {
            width: 30px;
            height: 30px;
            border: 1px solid #ddd;
            background: #f5f5f5;
            border-radius: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }
        
        .quantity-input {
            width: 50px;
            text-align: center;
        }
        
        .remove-item {
            color: #e74c3c;
            cursor: pointer;
            margin-left: 15px;
        }
        
        .empty-cart {
            text-align: center;
            padding: 30px;
            color: #6c757d;
        }
        
        @media (max-width: 768px) {
            .billing-container {
                flex-direction: column;
            }
            
            .row {
                flex-direction: column;
                gap: 0;
            }
            
            .products-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <div class="logo">Auto<span>Gear</span></div>
            <p class="tagline">Premium Car Accessories for Every Vehicle</p>
            <div class="nav-buttons">
                <button class="nav-btn" onclick="showPage('products')">Products</button>
                <button class="nav-btn" onclick="showPage('cart')">Cart</button>
                <button class="nav-btn" onclick="showPage('billing')">Checkout</button>
            </div>
        </header>
        
        <!-- Products Page -->
        <div id="products" class="page active">
            <h2>Our Car Accessories</h2>
            <div class="products-grid">
                <div class="product-card">
                    <div class="product-image">Car Floor Mats Image</div>
                    <div class="product-info">
                        <div class="product-name">Car Floor Mats</div>
                        <div class="product-price">$45.00</div>
                        <button class="add-to-cart" data-id="1" data-name="Car Floor Mats" data-price="45.00">Add to Cart</button>
                    </div>
                </div>
                
                <div class="product-card">
                    <div class="product-image">Steering Wheel Cover Image</div>
                    <div class="product-info">
                        <div class="product-name">Steering Wheel Cover</div>
                        <div class="product-price">$25.00</div>
                        <button class="add-to-cart" data-id="2" data-name="Steering Wheel Cover" data-price="25.00">Add to Cart</button>
                    </div>
                </div>
                
                <div class="product-card">
                    <div class="product-image">Phone Holder Image</div>
                    <div class="product-info">
                        <div class="product-name">Phone Holder</div>
                        <div class="product-price">$15.00</div>
                        <button class="add-to-cart" data-id="3" data-name="Phone Holder" data-price="15.00">Add to Cart</button>
                    </div>
                </div>
                
                <div class="product-card">
                    <div class="product-image">Air Freshener Image</div>
                    <div class="product-info">
                        <div class="product-name">Air Freshener</div>
                        <div class="product-price">$8.00</div>
                        <button class="add-to-cart" data-id="4" data-name="Air Freshener" data-price="8.00">Add to Cart</button>
                    </div>
                </div>
                
                <div class="product-card">
                    <div class="product-image">Car Cover Image</div>
                    <div class="product-info">
                        <div class="product-name">Car Cover</div>
                        <div class="product-price">$89.00</div>
                        <button class="add-to-cart" data-id="5" data-name="Car Cover" data-price="89.00">Add to Cart</button>
                    </div>
                </div>
                
                <div class="product-card">
                    <div class="product-image">Seat Covers Image</div>
                    <div class="product-info">
                        <div class="product-name">Seat Covers</div>
                        <div class="product-price">$75.00</div>
                        <button class="add-to-cart" data-id="6" data-name="Seat Covers" data-price="75.00">Add to Cart</button>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Cart Page -->
        <div id="cart" class="page">
            <h2>Your Shopping Cart</h2>
            <div class="cart-items" id="cart-items">
                <!-- Dynamic cart content will be inserted here -->
                <div class="empty-cart">Your cart is empty</div>
            </div>
            
            <div class="order-summary">
                <h2>Order Summary</h2>
                
                <div class="summary-item">
                    <span>Subtotal:</span>
                    <span class="summary-value" id="cart-subtotal">$0.00</span>
                </div>
                
                <div class="summary-item">
                    <span>Shipping:</span>
                    <span class="summary-value" id="cart-shipping">$0.00</span>
                </div>
                
                <div class="summary-item">
                    <span>Tax (8%):</span>
                    <span class="summary-value" id="cart-tax">$0.00</span>
                </div>
                
                <div class="order-total">
                    <span>Total:</span>
                    <span id="cart-total">$0.00</span>
                </div>
                
                <button class="btn" onclick="showPage('billing')">Proceed to Checkout</button>
            </div>
        </div>
        
        <!-- Billing Page -->
        <div id="billing" class="page">
            <h2>Checkout</h2>
            <div class="billing-container">
                <div class="billing-form">
                    <h2>Billing Information</h2>
                    <form id="billingForm">
                        <div class="form-group">
                            <label for="name">Full Name</label>
                            <input type="text" id="name" name="name" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="email">Email Address</label>
                            <input type="email" id="email" name="email" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="phone">Phone Number</label>
                            <input type="tel" id="phone" name="phone" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="address">Shipping Address</label>
                            <input type="text" id="address" name="address" required>
                        </div>
                        
                        <div class="row">
                            <div class="form-group">
                                <label for="city">City</label>
                                <input type="text" id="city" name="city" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="state">State</label>
                                <select id="state" name="state" required>
                                    <option value="">Select State</option>
                                    <option value="CA">California</option>
                                    <option value="TX">Texas</option>
                                    <option value="NY">New York</option>
                                    <option value="FL">Florida</option>
                                    <option value="IL">Illinois</option>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label for="zip">ZIP Code</label>
                                <input type="text" id="zip" name="zip" required>
                            </div>
                        </div>
                        
                        <h2>Payment Details</h2>
                        
                        <div class="form-group">
                            <label for="cardName">Name on Card</label>
                            <input type="text" id="cardName" name="cardName" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="cardNumber">Card Number</label>
                            <input type="text" id="cardNumber" name="cardNumber" required>
                        </div>
                        
                        <div class="row">
                            <div class="form-group">
                                <label for="expiry">Expiry Date</label>
                                <input type="text" id="expiry" name="expiry" placeholder="MM/YY" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="cvv">CVV</label>
                                <input type="text" id="cvv" name="cvv" required>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn">Complete Purchase</button>
                    </form>
                </div>
                
                <div class="order-summary">
                    <h2>Order Summary</h2>
                    
                    <div id="order-items">
                        <!-- Dynamic content will be inserted here -->
                        <div class="empty-cart">No items in cart</div>
                    </div>
                    
                    <div class="summary-item">
                        <span>Subtotal:</span>
                        <span class="summary-value" id="subtotal">$0.00</span>
                    </div>
                    
                    <div class="summary-item">
                        <span>Shipping:</span>
                        <span class="summary-value" id="shipping">$0.00</span>
                    </div>
                    
                    <div class="summary-item">
                        <span>Tax (8%):</span>
                        <span class="summary-value" id="tax">$0.00</span>
                    </div>
                    
                    <div class="order-total">
                        <span>Total:</span>
                        <span id="total">$0.00</span>
                    </div>
                    
                    <div class="payment-icons">
                        <div class="payment-icon">VISA</div>
                        <div class="payment-icon">MC</div>
                        <div class="payment-icon">AMEX</div>
                        <div class="payment-icon">PP</div>
                    </div>
                </div>
            </div>
        </div>
        
        <footer>
            <p>AutoGear &copy; 2023 - BCA University Project</p>
        </footer>
    </div>

    <script>
        // Cart object to store selected items
        let cart = JSON.parse(localStorage.getItem('cart')) || {};
        
        // Initialize the page
        document.addEventListener('DOMContentLoaded', function() {
            // Add event listeners to Add to Cart buttons
            document.querySelectorAll('.add-to-cart').forEach(button => {
                button.addEventListener('click', function() {
                    const id = this.getAttribute('data-id');
                    const name = this.getAttribute('data-name');
                    const price = parseFloat(this.getAttribute('data-price'));
                    
                    addToCart(id, name, price);
                    updateCartDisplay();
                    alert(`${name} added to cart!`);
                });
            });
            
            // Form submission
            document.getElementById('billingForm').addEventListener('submit', function(e) {
                e.preventDefault();
                if (Object.keys(cart).length === 0) {
                    alert('Please add items to your cart before completing your purchase.');
                    return;
                }
                alert('Thank you for your purchase! Your order has been placed successfully.');
                // Clear cart after successful purchase
                cart = {};
                localStorage.setItem('cart', JSON.stringify(cart));
                updateCartDisplay();
                showPage('products');
            });
            
            // Format card number input
            document.getElementById('cardNumber').addEventListener('input', function(e) {
                let value = e.target.value.replace(/\s+/g, '').replace(/[^0-9]/gi, '');
                let formattedValue = value.match(/.{1,4}/g)?.join(' ') || value;
                e.target.value = formattedValue;
            });
            
            // Format expiry date input
            document.getElementById('expiry').addEventListener('input', function(e) {
                let value = e.target.value.replace(/\s+/g, '').replace(/[^0-9]/gi, '');
                if (value.length >= 2) {
                    value = value.substring(0, 2) + '/' + value.substring(2, 4);
                }
                e.target.value = value;
            });
            
            // Initialize cart display
            updateCartDisplay();
        });
        
        // Show specific page and hide others
        function showPage(pageId) {
            document.querySelectorAll('.page').forEach(page => {
                page.classList.remove('active');
            });
            document.getElementById(pageId).classList.add('active');
            
            // Update cart display when showing cart or billing page
            if (pageId === 'cart' || pageId === 'billing') {
                updateCartDisplay();
            }
        }
        
        // Add item to cart
        function addToCart(id, name, price) {
            if (cart[id]) {
                cart[id].quantity += 1;
            } else {
                cart[id] = {
                    name: name,
                    price: price,
                    quantity: 1
                };
            }
            // Save to localStorage
            localStorage.setItem('cart', JSON.stringify(cart));
        }
        
        // Remove item from cart
        function removeFromCart(id) {
            delete cart[id];
            localStorage.setItem('cart', JSON.stringify(cart));
            updateCartDisplay();
        }
        
        // Update quantity of item in cart
        function updateQuantity(id, change) {
            if (cart[id]) {
                cart[id].quantity += change;
                if (cart[id].quantity <= 0) {
                    removeFromCart(id);
                } else {
                    localStorage.setItem('cart', JSON.stringify(cart));
                    updateCartDisplay();
                }
            }
        }
        
        // Update cart display on all pages
        function updateCartDisplay() {
            updateCartPage();
            updateBillingPage();
        }
        
        // Update the cart page
        function updateCartPage() {
            const cartItemsContainer = document.getElementById('cart-items');
            let subtotal = 0;
            
            // Clear the container
            cartItemsContainer.innerHTML = '';
            
            // Check if cart is empty
            if (Object.keys(cart).length === 0) {
                cartItemsContainer.innerHTML = '<div class="empty-cart">Your cart is empty</div>';
            } else {
                // Add each item to the cart
                for (const id in cart) {
                    const item = cart[id];
                    const itemTotal = item.price * item.quantity;
                    subtotal += itemTotal;
                    
                    const itemElement = document.createElement('div');
                    itemElement.className = 'cart-item';
                    itemElement.innerHTML = `
                        <div class="cart-item-info">
                            <div class="cart-item-name">${item.name}</div>
                            <div class="cart-item-price">$${item.price.toFixed(2)}</div>
                        </div>
                        <div class="cart-item-quantity">
                            <button class="quantity-btn" onclick="updateQuantity('${id}', -1)">-</button>
                            <input type="text" class="quantity-input" value="${item.quantity}" readonly>
                            <button class="quantity-btn" onclick="updateQuantity('${id}', 1)">+</button>
                            <span class="remove-item" onclick="removeFromCart('${id}')">Remove</span>
                        </div>
                        <div>$${itemTotal.toFixed(2)}</div>
                    `;
                    cartItemsContainer.appendChild(itemElement);
                }
            }
            
            // Calculate shipping
            const shipping = subtotal > 0 ? (subtotal > 100 ? 0 : 10) : 0;
            
            // Calculate tax (8%)
            const tax = subtotal * 0.08;
            
            // Calculate total
            const total = subtotal + shipping + tax;
            
            // Update summary values
            document.getElementById('cart-subtotal').textContent = `$${subtotal.toFixed(2)}`;
            document.getElementById('cart-shipping').textContent = `$${shipping.toFixed(2)}`;
            document.getElementById('cart-tax').textContent = `$${tax.toFixed(2)}`;
            document.getElementById('cart-total').textContent = `$${total.toFixed(2)}`;
        }
        
        // Update the billing page order summary
        function updateBillingPage() {
            const orderItemsContainer = document.getElementById('order-items');
            let subtotal = 0;
            
            // Clear the container
            orderItemsContainer.innerHTML = '';
            
            // Check if cart is empty
            if (Object.keys(cart).length === 0) {
                orderItemsContainer.innerHTML = '<div class="empty-cart">No items in cart</div>';
            } else {
                // Add each item to the order summary
                for (const id in cart) {
                    const item = cart[id];
                    const itemTotal = item.price * item.quantity;
                    subtotal += itemTotal;
                    
                    const itemElement = document.createElement('div');
                    itemElement.className = 'order-item';
                    itemElement.innerHTML = `
                        <div>
                            <div>${item.name}</div>
                            <div style="font-size: 14px; color: #666;">Qty: ${item.quantity}</div>
                        </div>
                        <div>$${itemTotal.toFixed(2)}</div>
                    `;
                    orderItemsContainer.appendChild(itemElement);
                }
            }
            
            // Calculate shipping
            const shipping = subtotal > 0 ? (subtotal > 100 ? 0 : 10) : 0;
            
            // Calculate tax (8%)
            const tax = subtotal * 0.08;
            
            // Calculate total
            const total = subtotal + shipping + tax;
            
            // Update summary values
            document.getElementById('subtotal').textContent = `$${subtotal.toFixed(2)}`;
            document.getElementById('shipping').textContent = `$${shipping.toFixed(2)}`;
            document.getElementById('tax').textContent = `$${tax.toFixed(2)}`;
            document.getElementById('total').textContent = `$${total.toFixed(2)}`;
        }
    </script>
</body>
</html>