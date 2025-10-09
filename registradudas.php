<html>
    <body>
        <?php 
            $errores = [];
            $email = $_POST["email"];
            if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
            } else {
                array_push($errores, "El correo no es válido.");
            }

            $asignatura = $_POST["asignatura"];
            $listaasignaturas = array('DEW', 'DOR', 'A10', 'DSW', 'DPL');

            if(in_array($asignatura, $listaasignaturas)){
            }
            else{
                array_push($errores, "No es una asignatura válida.");
            }

            $asunto = $_POST["asunto"];

            if (preg_match('~[0-9]+~', $asunto)) {
                array_push($errores, "No puedes poner números en el asunto.");
            }

            $descripcion = $_POST["desc"];

            $contenido = '"'.$email.'";"'.$asignatura.'";"'.$asunto.'";"'.$descripcion.'";'."\n";
            file_put_contents("data/dudas.csv", $contenido, FILE_APPEND | LOCK_EX);

            if(count($errores)>0) {
                foreach($errores as $error) {?>
                    <li><?= htmlspecialchars($error, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></li><br>
                    <?php
                }
                ?>
                <p><a href="formulario.php">Intentarlo de nuevo</a></p>
                <?php
            } else {?>
                <h1>Duda registrada correctamente</h2>
                <p><a href="formulario.php">Enviar otra duda</a></p><?php
            }
        ?>
        
    </body>
</html>