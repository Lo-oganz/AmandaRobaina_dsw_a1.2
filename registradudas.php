<html>
    <body>
        <?php 
            $email = $_POST["email"];
            $asignatura = $_POST["asignatura"];
            $asunto = $_POST["asunto"];
            $descripcion = $_POST["desc"];

            $contenido = '"'.$email.'";"'.$asignatura.'";"'.$asunto.'";"'.$descripcion.'";';
            file_put_contents("data/dudas.csv", $contenido, FILE_APPEND | LOCK_EX);
        ?>
        <h1>Duda registrada correctamente</h2>
        <p><a href="formulario.php">Enviar otra duda</a></p>
    </body>
</html>