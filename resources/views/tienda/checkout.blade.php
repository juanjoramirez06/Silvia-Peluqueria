<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Mercado Pago</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-light">
    <div class="container py-5">
        <h1 class="text-warning text-center mb-4">Confirmar Compra</h1>

        <!-- Resumen del carrito -->
        <div class="card bg-secondary mb-4">
            <div class="card-header text-center text-light fw-bold">
                Tu Carrito
            </div>
            <div class="card-body">
                <ul id="cart-summary" class="list-group list-group-flush bg-dark text-light"></ul>
                <div class="mt-3 text-end">
                    <h4>Total: <span id="cart-total" class="text-warning">0</span> COP</h4>
                </div>
            </div>
        </div>

        <!-- Botón de pago -->
        <div class="text-center">
            <button id="pay-button" class="btn btn-warning btn-lg">Pagar con Mercado Pago</button>
        </div>

        <!-- Loader -->
        <div id="loader" class="text-center mt-3" style="display: none;">
            <div class="spinner-border text-warning" role="status"></div>
            <p class="mt-2">Generando preferencia de pago...</p>
        </div>
    </div>

    <script>
        // Simula los productos del carrito (puedes remplazar esto con tu sistema real)
        const cartItems = JSON.parse(localStorage.getItem('cart')) || [
            { name: 'Corte de Cabello', quantity: 1, price: 15000 },
            { name: 'Tratamiento Capilar', quantity: 1, price: 20000 }
        ];

        // Renderizar carrito
        const cartSummary = document.getElementById('cart-summary');
        const cartTotal = document.getElementById('cart-total');

        let total = 0;
        cartItems.forEach(item => {
            total += item.quantity * item.price;

            const li = document.createElement('li');
            li.classList.add('list-group-item', 'bg-dark', 'text-light');
            li.innerHTML = `
                <div class="d-flex justify-content-between">
                    <span>${item.name} (x${item.quantity})</span>
                    <span>${item.price * item.quantity} COP</span>
                </div>
            `;
            cartSummary.appendChild(li);
        });

        // Costo de envío fijo (opcional)
        const shipping = 10000;
        total += shipping;

        const shippingLi = document.createElement('li');
        shippingLi.classList.add('list-group-item', 'bg-dark', 'text-warning', 'fw-bold');
        shippingLi.innerHTML = `
            <div class="d-flex justify-content-between">
                <span>Envío</span>
                <span>${shipping} COP</span>
            </div>
        `;
        cartSummary.appendChild(shippingLi);

        cartTotal.textContent = total;

        // Botón de pago
        const payButton = document.getElementById('pay-button');
        const loader = document.getElementById('loader');

        payButton.addEventListener('click', async () => {
            loader.style.display = 'block';
            payButton.disabled = true;

            try {
                const response = await fetch("{{ route('checkout.process') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    },
                    body: JSON.stringify({ items: cartItems })
                });

                const data = await response.json();

                if (data.init_point) {
                    window.location.href = data.init_point; // Redirige a Mercado Pago
                } else {
                    alert("Error al generar el pago. Intenta nuevamente.");
                    console.error(data);
                }

            } catch (error) {
                console.error("Error:", error);
                alert("Hubo un problema al conectar con el servidor.");
            } finally {
                loader.style.display = 'none';
                payButton.disabled = false;
            }
        });
    </script>
</body>
</html>
