<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atividade Aula 9</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            color: #333;
            margin: 0;
            padding: 20px;
            text-align: center;
        }
        h1 {
            color: #4CAF50;
            margin-bottom: 30px;
        }
        form {
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            max-width: 400px;
            margin: 0 auto 30px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        input[type="text"], input[type="email"], input[type="number"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }
        input[type="submit"] {
            background-color: #4CAF50;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }
        input[type="submit"]:hover {
            background-color: #45a049;
        }
        hr {
            margin: 30px 0;
            border: none;
            border-top: 1px solid #ddd;
        }
        table {
            margin: 0 auto;
            width: 80%;
            border-collapse: collapse;
            background-color: #fff;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            overflow: hidden;
        }
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #4CAF50;
            color: white;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
    </style>
</head>

<body style="text-align: center;">
    <h1>Formulario de identificação de funcionario</h1>
    <form action="#" method="post">
        <label>Nome: </label><br>
        <input type="text" name="nome" placeholder="Digite seu nome..."><br>

        <label>E-mail: </label><br>
        <input type="email" name="email" placeholder="Digite seu email.."><br>

        <label>Cargo: </label><br>
        <input type="text" name="cargo" placeholder="Digite seu cargo..."><br>

        <label>RF: </label><br>
        <input type="number" name="rf" placeholder="Digite seu RF..."><br>
        <br>
        <input type="submit" value="Enviar">
    </form>
    <br>
    <hr>


    <table border="1">
        <tr>
            <th>Nome</th>
            <th>E-mail</th>
            <th>Cargo</th>
            <th>RF</th>
        </tr>
        <?php

        session_start();

        if (!isset($_SESSION["registros"])) {
            $_SESSION["registros"] = [];
        }

        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $nome = $_POST["nome"];
            $email = $_POST["email"];
            $cargo = $_POST["cargo"];
            $rf = $_POST["rf"];

            $_SESSION["registros"][] = [
                "nome" => $nome,
                "email" => $email,
                "cargo" => $cargo,
                "rf" => $rf
            ];
        }

        foreach ($_SESSION["registros"] as $registro) {
            echo "<tr>";
            echo "<td>" . ($registro["nome"]) . "</td>";
            echo "<td>" . ($registro["email"]) . "</td>";
            echo "<td>" . ($registro["cargo"]) . "</td>";
            echo "<td>" . ($registro["rf"]) . "</td>";
            echo "</tr>";
        }
        ?>
    </table>
</body>

</html>