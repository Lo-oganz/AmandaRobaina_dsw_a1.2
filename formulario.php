<html>
    <body>
        <h1>Formulario de dudas</h1>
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
            <input type="submit">
        </form>
    </body>
</html>