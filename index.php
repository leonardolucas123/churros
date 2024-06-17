
<?php
function getUserIP() {
    if (isset($_SERVER['HTTP_CLIENT_IP']) && !empty($_SERVER['HTTP_CLIENT_IP'])) {
        $ip = $_SERVER['HTTP_CLIENT_IP'];
    } elseif (isset($_SERVER['HTTP_X_FORWARDED_FOR']) && !empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        $ip = explode(',', $_SERVER['HTTP_X_FORWARDED_FOR'])[0];
    } elseif (isset($_SERVER['REMOTE_ADDR'])) {
        $ip = $_SERVER['REMOTE_ADDR'];
    } else {
        $ip = 'IP não encontrado';
    }
    return $ip;
}

$ipUsuario = getUserIP();
$senhaCorreta = 'leo.rafa.SE.14';
$senhaIncorreta = false;

if ($ipUsuario == '192.168.100.49') {
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        if (isset($_POST['senha']) && $_POST['senha'] === $senhaCorreta) {
            header("Location: gerenciadorPedidos.php");
            exit();
        } else {
            $senhaIncorreta = true;
        }
    }
    ?>

    <!DOCTYPE html>
    <html lang="pt-BR">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Verificação de Senha</title>
        <style>
            .container2 {
                display: flex;
                justify-content: center;
                align-items: center;
                height: 100vh;
                background-color: #f4f4f4;
            }
            .form-box2 {
                background-color: #fff;
                padding: 20px;
                box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
                border-radius: 8px;
            }
            .form-box2 h2 {
                margin-bottom: 20px;
            }
            .form-box2 input[type="password"] {
                width: 100%;
                padding: 10px;
                margin-bottom: 10px;
                border: 1px solid #ccc;
                border-radius: 4px;
            }
            .form-box2 input[type="submit"] {
                width: 100%;
                padding: 10px;
                background-color: #007bff;
                border: none;
                color: #fff;
                border-radius: 4px;
                cursor: pointer;
            }
            .form-box2 input[type="submit"]:hover {
                background-color: #0056b3;
            }
            .error2 {
                color: red;
                margin-bottom: 10px;
            }
        </style>
    </head>
    <body>
        <div class="container">
            <div class="form-box">
                <h2>Digite a senha para acessar</h2>
                <?php if ($senhaIncorreta): ?>
                    <p class="error">Senha incorreta. Tente novamente.</p>
                <?php endif; ?>
                <form method="post">
                    <input type="password" name="senha" placeholder="Senha" required>
                    <input type="submit" value="Acessar">
                </form>
            </div>
        </div>
    </body>
    </html>

    <?php
    exit();
}
?>






<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="front/index.css">
    <title>Página de Compras</title>
</head>
<body class="body2">
    <div class="navbar">
        <a href="index.php"><img src="imgs/ss.png"></a>
        <a id="sal" href="#" onclick="removerd()">Salgados</a>
        <a id="doc" href="#" onclick="removers()">Doces</a>
        <a href="compra.php">Carrinho</a>
    </div>

    <div class="product-list">
        <div id="p1" class="product productd" onmouseover="sombra(event)" onmouseout="semsombra(event)">
            <img src="https://via.placeholder.com/150" alt="Produto 1">
            <h3>Churros de doce de leite</h3>
            <p>R$ 6,00</p>
            <button class="btnc">Adicionar ao carrinho</button>
        </div>
        <div id="p2" class="product productd" onmouseover="sombra(event)" onmouseout="semsombra(event)">
            <img src="https://via.placeholder.com/150" alt="Produto 2">
            <h3>Churros de chocolate</h3>
            <p>R$ 6,00</p>
            <button class="btnc">Adicionar ao carrinho</button>
        </div>
        <div id="p3" class="product productd" onmouseover="sombra(event)" onmouseout="semsombra(event)">
            <img src="imgs/churos/ChurrosNutela.jpeg" alt="Produto 3">
            <h3>Churros de nuttela</h3>
            <p>R$ 11,00</p>
            <button class="btnc">Adicionar ao carrinho</button>
        </div>
        <div id="p4" class="product productd" onmouseover="sombra(event)" onmouseout="semsombra(event)">
            <img src="imgs/churos/ChurrosPrestigio.jpeg" alt="Produto 4">
            <h3>Churros de prestígio</h3>
            <p>R$ 11,00</p>
            <button class="btnc">Adicionar ao carrinho</button>
        </div>
        <div id="p5" class="product productd" onmouseover="sombra(event)" onmouseout="semsombra(event)">
            <img src="imgs/churos/ChurrosAmendoinChocolate.jpeg" alt="Produto 4">
            <h3>Churros de chocolate com amendoim</h3>
            <p>R$ 11,00</p>
            <button class="btnc">Adicionar ao carrinho</button>
        </div>
        <div id="p7" class="product products" onmouseover="sombra(event)" onmouseout="semsombra(event)">
            <img src="imgs/churos/ChurrosPizza.jpeg" alt="Produto 4">
            <h3>Churros de pizza</h3>
            <p>R$ 12,00</p>
            <button class="btnc">Adicionar ao carrinho</button>
        </div>
        <div id="p8" class="product products" onmouseover="sombra(event)" onmouseout="semsombra(event)">
            <img src="imgs/churos/ChurrosCalabresa.jpeg" alt="Produto 4">
            <h3>Churros de calabresa</h3>
            <p>R$ 12,00</p>
            <button class="btnc">Adicionar ao carrinho</button>
        </div>
        <div id="p9" class="product products" onmouseover="sombra(event)" onmouseout="semsombra(event)">
            <img src="imgs/churos/ChurrosBacon.jpeg" alt="Produto 4">
            <h3>Churros de bacon</h3>
            <p>R$ 12,00</p>
            <button class="btnc">Adicionar ao carrinho</button>
        </div>
        <div id="p10" class="product products" onmouseover="sombra(event)" onmouseout="semsombra(event)">
            <img src="imgs/churos/ChurrosQueijo.jpeg" alt="Produto 4">
            <h3>Churros de 4 queijos</h3>
            <p>R$ 12,00</p>
            <button class="btnc">Adicionar ao carrinho</button>
        </div>

        <div id="p11" class="product products" onmouseover="sombra(event)" onmouseout="semsombra(event)">
            <img src="https://via.placeholder.com/150" alt="Produto 4">
            <h3>Churros de frango</h3>
            <p>R$ 12,00</p>
            <button class="btnc">Adicionar ao carrinho</button>
        </div>
        <div id="p12" class="product products" onmouseover="sombra(event)" onmouseout="semsombra(event)">
            <img src="imgs/churos/RisolesFrango.jpeg" alt="Produto 4">
            <h3>Risoles de frango</h3>
            <p>R$ 12,00</p>
            <button class="btnc">Adicionar ao carrinho</button>
        </div>
        <div id="p13" class="product products" onmouseover="sombra(event)" onmouseout="semsombra(event)">
            <img src="imgs/churos/RisolesQuejoPresunto.jpeg" alt="Produto 4">
            <h3>Risoles de presunto com queijo</h3>
            <p>R$ 12,00</p>
            <button class="btnc">Adicionar ao carrinho</button>
        </div>
        <div id="p14" class="product products" onmouseover="sombra(event)" onmouseout="semsombra(event)">
            <img src="imgs/churos/RisolesCarne.jpeg" alt="Produto 4">
            <h3>Risoles de Carne</h3>
            <p>R$ 12,00</p>
            <button class="btnc">Adicionar ao carrinho</button>
        </div>
    </div>

    <section class="footer">
        <h1>fjhsf</h1>
    </section>
    <script src="index.js"></script>
    <script src="front/front.js"></script>
</body>
</html>
