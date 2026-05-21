<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Antecessor e Sucessor</title>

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
            background-color: darkkhaki;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        main {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-start;
            padding: 40px 10px;
            background-color: aliceblue;
            overflow-y: auto;
        }

        #container-principal {
            min-height: 45vh;
            height: 45vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-end;
        }

        

        form {
            width: 250px;
            max-width: 95vw;
            display: flex;
            flex-direction: column;
            align-items: center;
            background-color: white;
            border-radius: 10px;
            padding: 20px;
            gap: 20px;
        }

        form input {
            width: 93%;
            border: 1px solid lightgrey;
            border-radius: 5px;
            padding: 7px;
        }

        form button {
            background-color: darkkhaki;
            width: 100%;
            border: none;
            padding: 10px;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            border-radius: 8px;
            color: black;
            transition: background-color 0.2s ease;
        }

        form button:hover {
            background-color: rgb(156, 152, 89);
        }

        form label {
            font-size: 16px;
        }
    </style>
</head>

<body>

    <header>
        <h1>CALCULO DE SALÁRIO</h1>
    </header>

    <main>

        <div id="container-principal">

            <form method="POST">

                <label for="salary">
                    Digite o salário:
                </label>

                <input
                    type="number"
                    id="salary"
                    name="salary"
                    placeholder="Digite o número">

                <button
                    id="btn-descobrir"
                    name="btn-sortear"
                    type="submit">
                    Descobrir
                </button>

            </form>

        </div>

        <?php
        
        ?>

    </main>

</body>

</html>