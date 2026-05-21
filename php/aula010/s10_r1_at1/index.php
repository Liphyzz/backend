<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>cadastro de aluno</title>
    <style>
        * {
            font-family: 'Comic Sans MS', 'Comic Sans', cursive, sans-serif;
        }
        html {
            height: 100vh;
            width: 100vw;
            margin: 0;
            display: flex;
            overflow-y: auto;
        }
        body {
            height: 100%;
            width: 100%;
            margin: 0;
            display: flex;
            flex-direction: column;
        }
        header {
            flex: 0;
            height: 8vh;
            width: 100%;
            background-color:darkkhaki;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        main {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 40px 10px;
            background-color:aliceblue;
            overflow-y: auto;
        }
        #container-principal {
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        form {
            width: 600px;
            max-width: 95vw;
            display: flex;
            flex-direction: column;
            background-color: white;
            border-radius: 10px;
            padding: 15px 15px 5px 15px;
        }

        form button {
            background-color: darkkhaki;
            margin: 30px 75px 25px 75px;
            border: none;
            padding: 10px;
            text-align: center;
            text-decoration: none;
            display: inline-block;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
            border-radius: 8px;
            color: #000000;
            transition: background-color 0.2s ease;
        }
        form button:hover {
            background-color: rgb(156, 152, 89);
        }

        form label {
            margin: 15px 0px 3px 0px;
        }
        form input {
            border: 1px solid lightgrey;
            border-radius: 5px;
            padding: 7px;
        }
        form select {
            border: 1px solid lightgrey;
            border-radius: 5px;
            padding: 5px;
            margin: 0px 0px 10px 0px;
        }
    </style>
</head>
<body>
    <header>
        <h1>CADASTRO DE ALUNOS</h1>
    </header>

    <main>
        <div id="conatainer-principal">
            <form method="POST">
                <h2>Cadastrar Aluno</h2>

                <label for="nome">Nome:</label>
                <input type="text" id="nome" name="nome" placeholder="Insira o nome" required>
                
                <label for="email">E-mail:</label>
                <input type="email" id="email" name="email" placeholder="xxxxx@gmail.com" required>

                <label for="tel">Telefone:</label>
                <input type="tel" id="tel" name="tel" placeholder="00 00000-0000" required>

                <label for="senha">Senha:</label>
                <input type="password" id="senha" name="senha" placeholder="Insira a senha" required>

                <label for="prefEstudo">Preferência de Estudo:</label>
                <select name="prefEstudo" id="prefEstudo">
                    <option value="Pares">Presencial</option>
                    <option value="Ímpares">EAD</option>
                </select>

                <button type="submit">Cadastrar</button>
            </form>
        </div>
        <?php
            $nome = $_POST["nome"];
            $email = $_POST["email"];
            $tel = $_POST["tel"];
            $senha = $_POST["senha"];
            $prefEstudo = $_POST["prefEstudo"];

            setcookie("pref_estudo", $prefEstudo, time() + 3600);


        ?>
    </main>
</body>
</html>