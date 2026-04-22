<x-app-layout>
    <div class="p-6">

    <h1 class="text-xl mb-4">POS</h1>

    <input type="text" id="search" placeholder="Buscar producto..." class="border p-2 w-full">

    <div id="products" class="grid grid-cols-4 gap-2 mt-4"></div>

    <hr class="my-6">

    <h2>Carrito</h2>

    <div id="cart"></div>

    <h3 class="mt-4">Total: $<span id="total">0</span></h3>

    <button onclick="checkout()" class="bg-green-500 text-white px-4 py-2 mt-4">
        Vender
    </button>

    </div>
</x-app-layout>

<script>
let products = []
let cart = []

// cargar productos desde API
async function loadProducts() {
    const res = await fetch('/api/products')
    products = await res.json()
    renderProducts(products)
}

function renderProducts(list) {
    const container = document.getElementById('products')
    container.innerHTML = ''

    list.forEach(p => {
        const btn = document.createElement('button')
        btn.innerText = p.name + ' $' + p.price
        btn.className = "border p-2"
        btn.onclick = () => addToCart(p)
        container.appendChild(btn)
    })
}

//agregar al carrito
function addToCart(product) {
    let existing = cart.find(i => i.product_id === product.id)

    if (existing) {
        existing.quantity++
    } else {
        cart.push({
            product_id: product.id,
            name: product.name,
            price: product.price,
            size_id: product.stock[0]?.size_id, // simplificado
            quantity: 1
        })
    }

    renderCart()
}

//render carrito
function renderCart() {
    const container = document.getElementById('cart')
    container.innerHTML = ''

    let total = 0

    cart.forEach((item, index) => {
        const div = document.createElement('div')

        const subtotal = item.price * item.quantity
        total += subtotal

        div.innerHTML = `
            ${item.name} x${item.quantity} = $${subtotal}
            <button onclick="removeItem(${index})">X</button>
        `

        container.appendChild(div)
    })

    document.getElementById('total').innerText = total
}

// eliminar item
function removeItem(index) {
    cart.splice(index, 1)
    renderCart()
}

//enviar venta
async function checkout() {
    await fetch('/admin/sales', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({ items: cart })
    })

    cart = []
    renderCart()
    alert('Venta realizada')
}

loadProducts()
</script>