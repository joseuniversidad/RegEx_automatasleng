<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <title>Document</title>
</head>
<style>
    body {
        background-color: #66b3ff;
        font-family: Arial, sans-serif;
    }

    .form-container {
        background: linear-gradient(#ffffff, #e6f2ff);
        width: 300px;
        margin: 100px auto;
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0px 0px 6px rgba(0, 0, 0, 0.5);
        text-align: left;
    }

    .form-container h2 {
        text-align: center;
        color: #00264d;
        margin-bottom: 20px;
    }

    label {
        font-weight: bold;
        color: #333;
        display: block;
        margin-top: 10px;
    }

    input[type="text"],
    input[type="email"] {
        width: 95%;
        padding: 6px;
        margin-top: 5px;
        background-color: #ffffcc;
        /* Fondo amarillo */
        border: 1px solid #999;
        border-radius: 4px;
    }

    .required {
        font-size: 12px;
        color: gray;
    }

    button {
        background-color: #0066cc;
        color: white;
        border: none;
        padding: 8px 16px;
        margin-top: 15px;
        border-radius: 6px;
        cursor: pointer;
        width: 100%;
        font-weight: bold;
    }

    button:hover {
        background-color: #004c99;
    }
</style>

<body>
    <?php
    if (isset($_POST['btnEnviar'])) {
        $nombre = $_POST['nombre'];
        $apellido = $_POST['apellido'];
        $email = $_POST['email'];

        $validaNombre = (
            preg_match("/[aeiouAEIOU]{3}/", $nombre) ||
            preg_match_all("/[aeiouAEIOU]/i", $nombre) >= 3 ||
            preg_match("/^\w+\s+\w+$/", $nombre) ||
            (strlen($nombre) >= 20 && strlen($nombre) <= 30) ||
            preg_match("/aa.*ee|ee.*aa/", $nombre)
        );

        $validaApellido = (
            preg_match("/[aeiouAEIOU]{3}/", $apellido) ||
            preg_match_all("/[aeiouAEIOU]/i", $apellido) >= 3 ||
            preg_match("/^\w+\s+\w+$/", $apellido) ||
            (strlen($apellido) >= 20 && strlen($apellido) <= 30) ||
            preg_match("/aa.*ee|ee.*aa/", $apellido)
        );


        $regexEmail = "/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/";
        $validaEmail = preg_match($regexEmail, $email);
        if ($validaNombre && $validaApellido && $validaEmail) {
            echo "<script>
        Swal.fire({
            icon: 'success',
            title: '¡Registro exitoso!',
            text: 'Se ha registrado satisfactoriamente.'
        }).then(function() {
    window.open('http://localhost/Progra_Automata/Direccion.php', '_blank');
});
    </script>";
        } else {
            echo "<script>
        Swal.fire({
            icon: 'error',
            title: 'Error de validación',
            text: 'Compruebe que los textos ingresados cumplen con las indicaciones sugeridas.'
        });
    </script>";
        }
    }

    ?>
    <div class="form-container">
        <h2>Formulario de Registro</h2>
        <form method="POST" action="">
            <label>Nombre <span style="color:gray;">(requerido)</span></label>
            <input type="text" name="nombre" required>

            <label>Apellido <span style="color:gray;">(requerido)</span></label>
            <input type="text" name="apellido" required>

            <label>Email <span style="color:gray;">(requerido)</span></label>
            <input type="text" name="email" required>

            <button type="submit" name="btnEnviar">Suscribirse</button>
        </form>
    </div>


</body>

</html>