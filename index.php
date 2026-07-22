// codigo html
// contiene el formulario en pantalla, es form = POST
// Pide el nombre e email.

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
      <form action = "datos.php" method = "POST">
        <h1> Bienvenid@! </h1>
        <label for="">Escribe tu nombre</label>
        <br>
        <input type= "text" name="nombre">
        <br>
        <label for="">Escribe tu email</label>
        <br>
         <input type= "text" name="email">
        <br>
        <button>Enviar</button>
</body>
</html>
