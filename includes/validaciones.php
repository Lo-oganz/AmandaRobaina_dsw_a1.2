<html>
    <body>
        <?php 
            
            $email = $_POST["email"];
            function validar_formato_email($email) {
                global $errores;
                if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    return true;
                } if ($email === '') {
                    return "Escriba un correo";
                } else {
                    return "El correo no es válido.";
                }
            }
            

            $asignatura = $_POST["asignatura"];
            $listaasignaturas = array('DEW', 'DOR', 'A10', 'DSW', 'DPL');
            function validar_asignatura($asignatura) {
                global $listaasignaturas;
                if(in_array($asignatura, $listaasignaturas)){
                    return true;
                }
                else{
                    return "No es una asignatura válida.";
                }  
            }
            

            $asunto = $_POST["asunto"];
            function validar_largoynumeros_asunto($asunto) {
                if ($asunto === '') {
                    return "Especifica un asunto";
                } if (mb_strlen($asunto) > 50) {
                    return "El asunto supera los 50 caracteres";
                } if (is_numeric($asunto)) {
                    return "No puede usar números en el asunto";
                } else {
                    return true;
                }
            }
                        

            $descripcion = $_POST["desc"];
            function validar_largo_descripcion($descripcion) {
                if (mb_strlen($descripcion) > 300) {
                    return "La descripción supera los 300 caracteres";
                } if ($descripcion === '') {
                    return "Escriba una descripción";
                } else {
                    return true;
                }
            }

            $temas = $_POST["temas"] ?? [];
            function validar_temas($temas) {
                if (!is_array($temas)) {
                    return "Debes seleccionar entre 1 y 3 temas.";
                }
                $count = count($temas);
                if ($count < 1) {
                    return "Selecciona al menos 1 tema.";
                }
                if ($count > 3) {
                    return "No puedes seleccionar más de 3 temas.";
                }
                return true;
            }
        
        ?>
    </body>
</html>