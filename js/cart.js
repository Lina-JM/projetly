if (typeof cart === "undefined") {
    var cart = []; // Prevent multiple declarations
}

document.addEventListener("DOMContentLoaded", function () {
    updateCartDisplay();
});

function addToCart(itemName, price, image = null) {
    if (!image) {
        const button = event.target;
        const itemContainer = button.closest(".item");
        const imgElement = itemContainer ? itemContainer.querySelector("img") : null;
        image = imgElement ? imgElement.src : "";
    }

    const existingItem = cart.find(item => item.name === itemName);
    if (existingItem) {
        existingItem.quantity++;
    } else {
        cart.push({ name: itemName, price: price, image: image, quantity: 1 });
    }

    updateCartDisplay();
}

function updateCartDisplay() {
    const cartItems = document.getElementById("cart-items");
    const cartTotal = document.getElementById("cart-total");
    const cartCount = document.getElementById("cart-count");

    if (!cartItems || !cartTotal || !cartCount) return;

    cartItems.innerHTML = "";
    let total = 0;

    cart.forEach((item, index) => {
        const li = document.createElement("li");
        li.className = "cart-item";

        const img = document.createElement("img");
        img.src = item.image;

        const detailsDiv = document.createElement("div");
        detailsDiv.className = "cart-item-details";
        detailsDiv.innerHTML = `<strong>${item.name}</strong><span>${item.price.toFixed(2)}€</span>`;

        const quantityDiv = document.createElement("div");
        quantityDiv.className = "cart-quantity-controls";

        const decreaseBtn = document.createElement("button");
        decreaseBtn.textContent = "-";
        decreaseBtn.onclick = () => {
            if (item.quantity > 1) {
                item.quantity--;
                updateCartDisplay();
            }
        };

        const qty = document.createElement("span");
        qty.textContent = item.quantity;
        qty.style.minWidth = "20px";
        qty.style.textAlign = "center";

        const increaseBtn = document.createElement("button");
        increaseBtn.textContent = "+";
        increaseBtn.onclick = () => {
            item.quantity++;
            updateCartDisplay();
        };

        const removeBtn = document.createElement("button");
        removeBtn.className = "cart-remove-button";
        removeBtn.textContent = "×";
        removeBtn.onclick = () => {
            cart.splice(index, 1);
            updateCartDisplay();
        };

        quantityDiv.appendChild(decreaseBtn);
        quantityDiv.appendChild(qty);
        quantityDiv.appendChild(increaseBtn);
        quantityDiv.appendChild(removeBtn); // NOW inside same div

        li.appendChild(img);
        li.appendChild(detailsDiv);
        li.appendChild(quantityDiv);
        cartItems.appendChild(li);

        total += item.price * item.quantity;
    });

    cartTotal.textContent = `${total.toFixed(2)}€`;
    cartCount.textContent = cart.length;
    cartCount.style.display = cart.length > 0 ? "block" : "none";
}
