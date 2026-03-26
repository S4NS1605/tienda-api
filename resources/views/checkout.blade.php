<h1>checkout</h1>

<div class="resumen">
    <form action="/checkout" method="post" id="checkout-form">
        @csrf
        <div id="product"></div>
        <button type="submit">Enviar</button>
    </form>
</div>

<script>
let carrito = JSON.parse(localStorage.getItem('carrito'))
let divproduct = document.getElementById("product")
let html = ''

carrito.map(product => {
    html += `<p>${product.cantidad}-${product.name} - ${product.cantidad * product.price}</p>`
    html += `<input type='hidden' name='product_id[]' value='${product.id}'>`
    html += `<input type='hidden' name='price[]' value='${product.price}'>`
    html += `<input type='hidden' name='cantidad[]' value='${product.cantidad}'>`
})

divproduct.innerHTML = html
</script>