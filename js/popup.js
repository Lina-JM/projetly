document.addEventListener("DOMContentLoaded", function () {
    const cartButton = document.querySelector(".cart");
    const overlay = document.getElementById("overlay");
    const checkoutButton = document.getElementById("checkoutButton");
    const checkoutForm = document.getElementById('checkoutForm');
    const cartDataFields = document.getElementById('cart-data-fields');

    if (checkoutForm) {
        checkoutForm.addEventListener('submit', function (event) {
            event.preventDefault();

            const selectedPaymentMethod = document.querySelector('input[name="payment_method"]:checked');
            const creditCardInputs = document.querySelectorAll('#credit-card-info input');

            if (selectedPaymentMethod) {
                if (selectedPaymentMethod.value === 'credit_card') {
                    creditCardInputs.forEach(input => input.setAttribute('required', 'required'));
                } else {
                    creditCardInputs.forEach(input => input.removeAttribute('required'));
                }
            }

            if (cartDataFields) {
                cartDataFields.innerHTML = '';
                cart.forEach(item => {
                    ['name', 'quantity', 'price'].forEach(field => {
                        const input = document.createElement('input');
                        input.type = 'hidden';
                        input.name = field === 'name' ? 'product_name[]' : `${field}[]`;
                        input.value = item[field];
                        cartDataFields.appendChild(input);
                    });
                });
            }

            if (checkoutForm.checkValidity()) {
                const formData = new FormData(checkoutForm);

                fetch('save_order.php', {
                    method: 'POST',
                    body: formData
                })
                    .then(response => response.text())
                    .then(data => {
                        alert("Your order has been placed successfully!");
                        cart = [];
                        updateCartDisplay();
                        closeCheckout();
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert("There was a problem placing your order. Please try again.");
                    });
            } else {
                checkoutForm.reportValidity();
            }
        });
    }

    if (cartButton) {
        cartButton.addEventListener("click", toggleCart);
    }

    if (checkoutButton) {
        checkoutButton.addEventListener("click", function () {
            if (cart.length === 0) {
                alert("Your cart is empty!");
                return;
            }
            if (typeof isLoggedIn !== "undefined" && !isLoggedIn) {
                alert("You must log in first to continue!");
                setTimeout(() => window.location.href = "login_register.php", 2000);
                return;
            }
            closeCart();
            openCheckout();
        });
    }

    if (overlay) {
        overlay.addEventListener("click", () => {
            closeCart();
            closeCheckout();
        });
    }
});

function toggleCart() {
    const cartPopup = document.getElementById("popup-cart");
    const overlay = document.getElementById("overlay");
    if (cartPopup && overlay) {
        cartPopup.classList.toggle("active");
        overlay.classList.toggle("active");
    }
}

function openCheckout() {
    const checkoutPopup = document.getElementById("popup-checkout");
    const overlay = document.getElementById("overlay");
    if (checkoutPopup && overlay) {
        checkoutPopup.classList.add("active");
        overlay.classList.add("active");
    }
}

function closeCart() {
    const cartPopup = document.getElementById("popup-cart");
    const overlay = document.getElementById("overlay");
    if (cartPopup && overlay) {
        cartPopup.classList.remove("active");
        overlay.classList.remove("active");
    }
}

function closeCheckout() {
    const checkoutPopup = document.getElementById("popup-checkout");
    const overlay = document.getElementById("overlay");
    if (checkoutPopup && overlay) {
        checkoutPopup.classList.remove("active");
        overlay.classList.remove("active");
    }
}

function toggleCardInput() {
    const creditCardInfo = document.getElementById('credit-card-info');
    const paymentMethods = document.getElementsByName('payment_method');

    if (!creditCardInfo) return;

    let selectedPayment = '';
    for (let method of paymentMethods) {
        if (method.checked) {
            selectedPayment = method.value;
            break;
        }
    }

    if (selectedPayment === 'credit_card') {
        creditCardInfo.style.display = 'block';
        document.querySelectorAll('#credit-card-info input').forEach(input => {
            input.setAttribute('required', 'required');
        });
    } else {
        creditCardInfo.style.display = 'none';
        document.querySelectorAll('#credit-card-info input').forEach(input => {
            input.removeAttribute('required');
        });
    }
}
