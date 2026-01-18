// Ładowanie koszyka z localStorage przy starcie
let cart = JSON.parse(localStorage.getItem('cart')) || [];

// Renderuj koszyk jeśli jesteśmy na podstronie koszyka
document.addEventListener("DOMContentLoaded", () => {
    if (document.getElementById('cart-list')) {
        renderCart();
    }
    if (document.getElementById('my-orders-list')) {
        renderMyOrders();
    }
    if (document.getElementById('admin-content')) {
        checkAdminLogin();
    }
});

function addToCart(id, name, price) {
    cart.push({ id, name, price });
    saveCart();
    alert("Dodano do koszyka: " + name);
}

function saveCart() {
    localStorage.setItem('cart', JSON.stringify(cart));
}

function renderCart() {
    const container = document.getElementById('cart-list');
    if (!container) return; // Nie rób nic jeśli nie ma elementu (np. na stronie głównej)

    const totalElem = document.getElementById('total-price');
    
    container.innerHTML = '';
    let total = 0;

    cart.forEach((item) => {
        total += parseFloat(item.price);
        // Dodajemy index elementu do przycisku usuwania
        container.innerHTML += `
            <div class="cart-item">
                <span>${item.name} - ${item.price} PLN</span>
                <button onclick="removeFromCart(${cart.indexOf(item)})">Usuń</button>
            </div>
        `;
    });

    totalElem.innerText = total.toFixed(2);
}

function removeFromCart(index) {
    cart.splice(index, 1);
    saveCart();
    renderCart();
}

async function submitOrder() {
    if (cart.length === 0) return alert("Koszyk jest pusty!");
    
    const name = document.getElementById('customerName').value;
    const address = document.getElementById('customerAddress').value;

    if (!name || !address) return alert("Wypełnij dane dostawy!");

    const payload = {
        cart: cart,
        customer: { name, address }
    };

    try {
        const response = await fetch('order/submit.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload)
        });

        const result = await response.json();

        if (result.success) {
            alert("Sukces! Numer zamówienia: " + result.order_id);
            saveOrderToCookie(result.order_id, cart);
            cart = [];
            saveCart();
            renderCart();
            document.getElementById('customerName').value = '';
            document.getElementById('customerAddress').value = '';
        } else {
            alert("Błąd serwera: " + result.message);
        }
    } catch (error) {
        console.error(error);
        alert("Błąd połączenia. Sprawdź konsolę.");
    }
}

// --- COOKIES & MOJE ZAMÓWIENIA ---

function saveOrderToCookie(orderId, cartItems) {
    let myOrders = getCookie('my_orders');
    myOrders = myOrders ? JSON.parse(myOrders) : [];
    
    const now = new Date();
    const dateStr = now.toLocaleDateString() + ' ' + now.toLocaleTimeString();
    
    let total = 0;
    cartItems.forEach(i => total += parseFloat(i.price));

    myOrders.push({
        id: orderId,
        date: dateStr,
        timestamp: now.getTime(),
        total: total.toFixed(2),
        items: cartItems.length
    });

    // Sortowanie od najnowszego do najstarszego (wg timestamp)
    myOrders.sort((a, b) => b.timestamp - a.timestamp);

    setCookie('my_orders', JSON.stringify(myOrders), 30); // 30 dni
}

function renderMyOrders() {
    const container = document.getElementById('my-orders-list');
    let myOrders = getCookie('my_orders');
    
    if (!myOrders) {
        container.innerHTML = '<p>Brak historii zamówień.</p>';
        return;
    }

    myOrders = JSON.parse(myOrders);
    // Sortowanie od najnowszego do najstarszego
    myOrders.sort((a, b) => b.timestamp - a.timestamp);

    container.innerHTML = '';

    myOrders.forEach(order => {
        container.innerHTML += `
            <div class="order-card">
                <h3>Zamówienie #${order.id}</h3>
                <p><strong>Data:</strong> ${order.date}</p>
                <p><strong>Kwota:</strong> ${order.total} PLN</p>
                <p><strong>Ilość produktów:</strong> ${order.items}</p>
            </div>
        `;
    });
}

function setCookie(name, value, days) {
    let expires = "";
    if (days) {
        const date = new Date();
        date.setTime(date.getTime() + (days*24*60*60*1000));
        expires = "; expires=" + date.toUTCString();
    }
    document.cookie = name + "=" + (encodeURIComponent(value) || "")  + expires + "; path=/";
}

function getCookie(name) {
    const nameEQ = name + "=";
    const ca = document.cookie.split(';');
    for(let i=0;i < ca.length;i++) {
        let c = ca[i];
        while (c.charAt(0)==' ') c = c.substring(1,c.length);
        if (c.indexOf(nameEQ) == 0) return decodeURIComponent(c.substring(nameEQ.length,c.length));
    }
    return null;
}

// --- REZERWACJE ---

async function submitReservation() {
    const date = document.getElementById('resDate').value;
    const time = document.getElementById('resTime').value;
    const people = document.getElementById('resPeople').value;

    if(!date || !time) return alert("Wybierz datę i godzinę");

    try {
        const response = await fetch('reservation/submit', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ date, time, people })
        });
        const result = await response.json();
        if(result.success) {
            alert("Rezerwacja została zapisana!");
            // Reset formularza
            document.getElementById('resDate').value = '';
            document.getElementById('resTime').value = '';
        } else {
            alert("Błąd: " + result.message);
        }
    } catch(e) {
        console.error(e);
        alert("Błąd połączenia");
    }
}

// --- ADMIN PANEL ---

function checkAdminLogin() {
    // Sprawdzamy czy jest sesja (uproszczone - w prawdziwej aplikacji sprawdzalibyśmy endpointem 'check-session')
    // Tutaj po prostu pokazujemy formularz logowania, a po zalogowaniu ładujemy dane.
    // Jeśli użytkownik odświeży stronę, będzie musiał zalogować się ponownie (chyba że PHP trzyma sesję).
    // W tym kodzie PHP trzyma sesję, więc spróbujmy załadować dane. Jeśli dostaniemy 403, pokażemy login.
    loadAdminData();
}

async function adminLogin() {
    const username = document.getElementById('adminUser').value;
    const password = document.getElementById('adminPass').value;

    try {
        const response = await fetch('admin/login', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ username, password })
        });
        const result = await response.json();

        if (result.success) {
            document.getElementById('login-form').style.display = 'none';
            document.getElementById('admin-data').style.display = 'block';
            loadAdminData();
        } else {
            alert("Błąd logowania: " + (result.message || "Nieznany błąd"));
        }
    } catch (e) {
        console.error(e);
        alert("Błąd połączenia");
    }
}

async function loadAdminData() {
    // Ładowanie zamówień
    const response = await fetch('admin/orders');
    
    if (response.status === 403) {
        // Brak dostępu - pokaż formularz logowania
        document.getElementById('login-form').style.display = 'block';
        document.getElementById('admin-data').style.display = 'none';
        return;
    }

    document.getElementById('login-form').style.display = 'none';
    document.getElementById('admin-data').style.display = 'block';

    const orders = await response.json();
    const container = document.getElementById('orders-list');
    container.innerHTML = '';

    if (orders.length === 0) {
        container.innerHTML = '<p>Brak zamówień.</p>';
    } else {
        orders.forEach(order => {
            container.innerHTML += `
                <div class="admin-item">
                    <strong>ID: ${order.id}</strong> - ${order.customer_name}<br>
                    Adres: ${order.customer_address}<br>
                    Zamówienie: ${order.order_details || 'Brak szczegółów'}<br>
                    Kwota: ${order.total_price} PLN<br>
                    <button onclick="deleteOrder(${order.id})" style="background: red; color: white; border: none; padding: 5px; margin-top: 5px; cursor: pointer;">Usuń</button>
                </div>
            `;
        });
    }

    // Ładowanie rezerwacji
    const resResponse = await fetch('admin/reservations');
    const reservations = await resResponse.json();
    const resContainer = document.getElementById('reservations-list');
    resContainer.innerHTML = '';

    if (reservations.length === 0) {
        resContainer.innerHTML = '<p>Brak rezerwacji.</p>';
    } else {
        reservations.forEach(res => {
            resContainer.innerHTML += `
                <div class="admin-item">
                    <strong>Data:</strong> ${res.reservation_date} ${res.reservation_time}<br>
                    <strong>Osób:</strong> ${res.people}<br>
                    <em>Złożono: ${res.created_at}</em>
                </div>
            `;
        });
    }
}

async function deleteOrder(id) {
    if (!confirm("Czy na pewno chcesz usunąć zamówienie nr " + id + "?")) return;

    await fetch('admin/delete', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ id })
    });
    loadAdminData();
}