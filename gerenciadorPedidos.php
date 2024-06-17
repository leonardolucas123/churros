<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="gerenciadorPedidos.css">
    <title>Gestor de Pedidos</title>
</head>
<body>
    <div class="navbar">
        <a href="#">Pedidos Pendentes</a>
        <a href="#">Pedidos em Andamento</a>
        <a href="#">Histórico de Pedidos</a>
        <a href="#">Configurações</a>
    </div>

    <div class="product-list">
        <div class="product" onmouseover="sombra(event)" onmouseout="semsombra(event)">
            <img src="https://via.placeholder.com/150" alt="Produto 1">
            <h3>Churros de doce de leite</h3>
            <p>R$ 6,00</p>
            <button class="btnc">Marcar como entregue</button>
        </div>
        <div class="product" onmouseover="sombra(event)" onmouseout="semsombra(event)">
            <img src="https://via.placeholder.com/150" alt="Produto 2">
            <h3>Churros de chocolate</h3>
            <p>R$ 6,00</p>
            <button class="btnc">Marcar como entregue</button>
        </div>
        <div class="product" onmouseover="sombra(event)" onmouseout="semsombra(event)">
            <img src="https://via.placeholder.com/150" alt="Produto 3">
            <h3>Churros de nutella</h3>
            <p>R$ 11,00</p>
            <button class="btnc">Marcar como entregue</button>
        </div>
        <!-- Mais produtos aqui -->
    </div>

    <section class="footer">
        <h1>Rodapé do Gestor de Pedidos</h1>
    </section>

    <script src="index.js"></script>
</body>
</html>
