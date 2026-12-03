// assets/js/script.js
// Beginner-friendly client-side helper functions

document.addEventListener('DOMContentLoaded', function() {
    // Dynamic calculation for Order and Price
    const qtyInput = document.getElementById('order_quantity');
    const unitPriceInput = document.getElementById('unit_price');
    const totalPriceDisplay = document.getElementById('total_price_display');
    const totalPriceInput = document.getElementById('total_price_input');

    if (qtyInput && unitPriceInput && totalPriceDisplay) {
        function calculateTotal() {
            const qty = parseFloat(qtyInput.value) || 0;
            const price = parseFloat(unitPriceInput.value) || 0;
            const total = qty * price;
            totalPriceDisplay.textContent = '৳' + total.toFixed(2);
            if (totalPriceInput) {
                totalPriceInput.value = total.toFixed(2);
            }
        }

        qtyInput.addEventListener('input', calculateTotal);
        calculateTotal();
    }

    // Auto-dismiss alert after 5 seconds
    const alerts = document.querySelectorAll('.alert-dismissible');
    alerts.forEach(function(alert) {
        setTimeout(function() {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }, 6000);
    });
});
