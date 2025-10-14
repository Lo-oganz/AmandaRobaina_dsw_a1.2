<html>
    <body>
        <?php 

            //Con esta línea llamanos al fichero de validaciones para luego llamar a sus respectivas funciones.
            require_once __DIR__ . '/includes/validaciones.php';

            //Aquí vamos guardando las respuestas de cada función en el array de errores para mostrarlo al final.
            $errores = [];
            $err = validar_formato_email($email);
            if ($err !== true){
                $errores['email'] = $err;
            }
            $err = validar_asignatura($asignatura);
            if ($err !== true){
                $errores['asignatura'] = $err;
            }
            $err = validar_largoynumeros_asunto($asunto);
            if ($err !== true){
                $errores['asunto'] = $err;
            }
            $err = validar_largo_descripcion($descripcion);
            if ($err !== true){
                $errores['desc'] = $err;
            }
            $err = validar_temas($temas);
            if ($err !== true) {
                $errores['temas'] = $err;
            }

            //Si está vacío el array de errores, se guarda la duda en el .csv.
            if (empty($errores)) {
                $temas_string = implode(",", $temas);
                $contenido = '"'.$email.'";"'.$asignatura.'";"'.$asunto.'";"'.$descripcion.'";"'.$temas_string.'"'."\n";
                file_put_contents("data/dudas.csv", $contenido, FILE_APPEND | LOCK_EX);
            }
            
            //
            if(count($errores)>0) {
                foreach($errores as $error) {?>
                    <li>
                        <?= htmlspecialchars($error, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
                    </li>
                    <br>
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