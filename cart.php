<?php
include 'U_HEADER.php';
include 'connection.php';
?>

<div class="container mt-5 text-center">
    <h1 class="mb-4" style="margin-top: 100px;">Your Cart</h1>
    <div id="cart-container">
        <!-- Cart table will load here via AJAX -->
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
function loadCart() {
    $.ajax({
        url: 'cart_ajax.php',
        method: 'GET',
        success: function(data) {
            $('#cart-container').html(data);
        }
    });
}

function incQty(oid) {
    $.ajax({
        url: 'cart_ajax.php',
        method: 'GET',
        data: { action: 'inc', id: oid },
        success: function() {
            loadCart();
        }
    });
}

function decQty(oid) {
    $.ajax({
        url: 'cart_ajax.php',
        method: 'GET',
        data: { action: 'dec', id: oid },
        success: function() {
            loadCart();
        }
    });
}

function deleteItem(oid) {
    $.ajax({
        url: 'cart_ajax.php',
        method: 'GET',
        data: { action: 'delete', id: oid },
        success: function() {
            loadCart();
        }
    });
}

function clearCart() {
    $.ajax({
        url: 'cart_ajax.php',
        method: 'GET',
        data: { action: 'clear' },
        success: function() {
            loadCart();
        }
    });
}

// Load cart initially
$(document).ready(function() {
    loadCart();
});
</script>

<?php include 'U_FOOTER.php'; ?>
