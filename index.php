<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="datos.php" method="post">
        <fieldset>
            <div>
            <label for="">NUMERO1</label>
            <input type="number" name="numero1">
            </div>
            <div>
            <label for="">NUMERO2</label>
            <input type="number" name="numero2">
            </div>
            <br>
            <div>
                <label for="">Selecciona la opcion que quieres realizar</label>
                <input type="radio" name="1"  value="1">Suma</input>
                <input type="radio" name="1"  value="2">Resta</input>
                <input type="radio" name="1"  value="3">Multiplicacion</input>
                <input type="radio" name="1"  value="4">Division</input>
            </div>
            <br>
            <button>enviar</button>
        </fieldset>
    </form>
                
</body>
</html>