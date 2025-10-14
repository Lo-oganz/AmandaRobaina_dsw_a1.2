<html>
    <head>
        <link rel="stylesheet" href="style/estilos.css">
    </head>
    <body>
        <div class="bg">
            <h1>Formulario de dudas</h1>
            <hr>
            <form action="registradudas.php" method="POST">
                Escriba su e-mail: <input type="text" name="email"><br>
                <br>
                Seleccione una opción:
                <select name="asignatura">
                    <option value="DEW">DEW</option>
                    <option value="DOR">DOR</option>
                    <option value="A10">A10</option>
                    <option value="DSW">DSW</option>
                    <option value="DPL">DPL</option>
                </select>
                <br><br>
                Asunto: <input type="text" name="asunto" maxlength="50"><br>
                <br>
                Descripción: <textarea name="desc" maxlength="300"></textarea>
                <br><br>
                <input type="checkbox" name="temas[]" id="Linux" value="Linux">
                <label for="Linux">Linux</label><br>

                <input type="checkbox" name="temas[]" id="Windows" value="Windows">
                <label for="Windows">Windows</label><br>

                <input type="checkbox" name="temas[]" id="PHP" value="PHP">
                <label for="PHP">PHP</label><br>

                <input type="checkbox" name="temas[]" id="HTML" value="HTML">
                <label for="HTML">HTML</label><br>

                <input type="checkbox" name="temas[]" id="Javascript" value="Javascript">
                <label for="Javascript">Javascript</label><br>

                <input type="checkbox" name="temas[]" id="Bash" value="Bash">
                <label for="Bash">Bash</label><br>

                <input type="checkbox" name="temas[]" id="Calificaciones" value="Calificaciones">
                <label for="Calificaciones">Calificaciones</label><br>

                <input type="checkbox" name="temas[]" id="Actividades" value="Actividades">
                <label for="Actividades">Actividades</label><br>

                <input type="checkbox" name="temas[]" id="Exámenes" value="Exámenes">
                <label for="Exámenes">Exámenes</label><br>

                <input type="checkbox" name="temas[]" id="Otros" value="Otros">
                <label for="Otros">Otros</label><br>

                <br>
                <div class="boton_div">
                    <input type="submit" class="boton">
                </div>
            </form>
        </div>
    </body>
</html>