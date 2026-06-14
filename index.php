<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login do Sistema</title>

   <style>
    *{
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: Arial, Helvetica, sans-serif;
    }

    body{
        background: linear-gradient(rgba(0,0,0,0.85), rgba(0,0,0,0.85)),
                    url('https://images.unsplash.com/photo-1534438327276-14e5300c3a48');
        background-size: cover;
        background-position: center;
        height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .login{
        width: 350px;
        padding: 35px;
        background: rgba(20,20,20,0.95);
        border: 2px solid #ff0000;
        border-radius: 15px;
        box-shadow: 0 0 25px rgba(255,0,0,0.5);
    }

    .login h2{
        text-align: center;
        color: #ff0000;
        margin-bottom: 25px;
        text-transform: uppercase;
        letter-spacing: 2px;
    }

    label{
        color: white;
        font-weight: bold;
    }

    input{
        width: 100%;
        padding: 12px;
        margin-top: 8px;
        margin-bottom: 18px;
        border: 1px solid #444;
        border-radius: 8px;
        background-color: #2b2b2b;
        color: white;
        font-size: 15px;
    }

    input:focus{
        outline: none;
        border-color: #ff0000;
        box-shadow: 0 0 10px rgba(255,0,0,0.7);
    }

    button{
        width: 100%;
        padding: 12px;
        background: #ff0000;
        color: white;
        border: none;
        border-radius: 8px;
        font-size: 16px;
        font-weight: bold;
        cursor: pointer;
        transition: 0.3s;
        text-transform: uppercase;
    }

    button:hover{
        background: #cc0000;
        transform: scale(1.03);
    }

    .logo{
        text-align: center;
        color: white;
        font-size: 28px;
        font-weight: bold;
        margin-bottom: 20px;
    }

    .logo span{
        color: #ff0000;
    }
    </style>
</head>
<body>

    <div class="login">
        <div class="logo">
            POWER <span>GYM</span>
        </div>
        <h2>Login</h2>

        <form action="validar.php" method="POST">
            <label>Usuário</label>
            <input type="text" name="usuario" placeholder="Digite seu usuário" required>

            <label>Senha</label>
            <input type="password" name="senha" placeholder="Digite sua senha" required>

            <button type="submit">Entrar</button>
        </form>
    </div>

</body>
</html>