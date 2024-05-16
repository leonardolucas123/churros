<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="compra.css">
    <title>Página de Compras</title>

</head>
<body class="body2">
    <div class="navbar">
        <a href="index.php"><img src="imgs/ss.png"></a>
        <a href="#" onclick="removerd()">Salgados</a>
        <a href="#" onclick="removers()">Doces</a>
        <a href="compra.php">Carrinho</a>
    </div>

    <div class="product-list">
        <div class="product">
            <img src="https://via.placeholder.com/150" alt="Produto 1">
            <h3>Churros de doce de leite</h3>
            <p>R$ 100,00</p>
            <input class="quantidade" type="number" id="quantity" name="quantity" min="1" value="1">
        </div>
        <div class="product">
            <img src="https://via.placeholder.com/150" alt="Produto 2">
            <h3>Churros de chocolate</h3>
            <p>R$ 200,00</p>
        </div>
        <div class="product">
            <img src="https://via.placeholder.com/150" alt="Produto 3">
            <h3>Churros de nuttela</h3>
            <p>R$ 300,00</p>
        </div>
        <div class="product">
            <img src="https://via.placeholder.com/150" alt="Produto 4">
            <h3>Produto 4</h3>
            <p>R$ 400,00</p>
        </div>
    </div>

    <section class="footer">
        <h2>cart_accessibility_footer</h2>
    
        <div class="section">
            <div class="select-all">
                <label class="stardust-checkbox">
                    <input class="stardust-checkbox_input" type="checkbox" aria-checked="false" aria-disabled="false">
                    Confirmo que revisei antes de finalizar o pedido.
                </label>
                <div class="total">
                    <div>Total (0 Churros):</div>
                    <div>R$0,00</div>
                </div>
            </div>
        </div>
    
        <div class="section">
            <div class="button-group">
                <button class="secondary">Finalizar pedido</button>
                <button class="secondary">Remover todos</button>
            </div>
        </div>
    </section>
</body>

<script>
    document.getElementById('increase').addEventListener('click', function() {
    var quantityInput = document.getElementById('quantity');
    quantityInput.value = parseInt(quantityInput.value) + 1;
});
</script>

</html>
