<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="" method="post">
    <label>Nome: </label>
    <input type="text" name="nome" placeholder="Digite seu nome..."><br>
    <label>E-mail: </label>
    <input type="email" name="email" placeholder="Digite seu email.."><br>
    <input type="submit" value="Enviar">
    </form>

    <?php 
    function exibirCampo($label, $valor){
        echo "$label : $valor <br>";
    }

    if(isset($_POST["nome"], $_POST["email"])){
        exibirCampo("Nome: ", $_POST["nome"]);
        exibirCampo("Email: ", $_POST["email"]);
    };

    
    ?>
</body>
</html>