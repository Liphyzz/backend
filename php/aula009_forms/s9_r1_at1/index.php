<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>pares e ímpares</title>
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
        <h1>PARES E ÍMPARES</h1>
    </header>

    <main>
        <div id="container-principal">
            <h3>Insira o valor mínimo e valor máximo e encontrarás todos os pares ou ímpares entre eles:</h3>
            <form method="POST" action="process.php">
        
                <label for="minvalue">Valor mínimo:</label>
                <input type="number" name="minvalue" id="minvalue" placeholder="Insira o valor mínimo" required>
        
                <label for="maxvalue">Valor máximo:</label>
                <input type="number" name="maxvalue" id="maxvalue" placeholder="Insira o valor máximo" required>
    
                <label for="tipo">Pares ou Ímpares?</label>
                <select name="tipo" id="tipo">
                    <option value="Pares">Pares</option>
                    <option value="Ímpares">Ímpares</option>
                </select>
    
                <button type="submit">Enviar</button>
            </form>
        </div>
    </main>
</body>

</html>