<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <title>Document</title>
</head>
<style>
    body {
        background: #f2f6fc;
        min-height: 100vh;
    }

    .jumbotron-custom {
        background: #e9ecef;
        border-radius: 20px;
        box-shadow: 0 4px 24px rgba(0, 0, 0, 0.10);
        padding: 48px 32px;
        margin-top: 60px;
        text-align: center;
    }

    h1 {
        margin-bottom: 24px;
        color: #0d6efd;
    }

    label {
        font-weight: 500;
        color: #333;
        font-family: opensans, sans-serif;
        font-size: 22px;
    }

    input[type="text"],
    input[type="email"] {
        border-radius: 8px;
        width: 60%;
        margin: 0 auto;
        display: block;
        text-align: center;
    }

    .btn-primary {
        width: 60%;
        border-radius: 8px;
        font-weight: 600;
        margin: 0 auto;
        display: block;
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
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                  <div class="alert alert-info mb-4 text-start" role="alert">
                <strong>INDICACIONES SUGERIDAS PARA LOS CAMPOS NOMBRE Y APELLIDO:</strong>
                <ul class="mb-0">
                    <li>a. Coincida con tres vocales seguidas.</li>
                    <li>b. Coincida con tres vocales.</li>
                    <li>c. Coincida con dos palabras.</li>
                    <li>d. Coincida con una frase de entre 20 y 30 caracteres.</li>
                    <li>e. Coincida con dos «a» seguidas y dos «e» seguidas en cualquier orden.</li>
                </ul>
            </div>
                <div class="jumbotron-custom">
                    <form method="POST">
                        <h1>Formulario de Registro</h1>
                        <h2>Bienvenidos a Expresiones Regulares</h2>
                        <div class="mb-3 mt-3">
                            <label for="">Nombre:</label>
                            <input type="text" name="nombre" autofocus>
                        </div>
                        <div class="mb-3">
                            <label for="">Apellido:</label>
                            <input type="text" name="apellido" autofocus>
                        </div>
                        <div class="mb-3">
                            <label for="">Email:</label>
                            <input type="email" name="email" autofocus>
                        </div>
                        <input type="submit" name="btnEnviar" class="btn btn-primary mt-3" value="Registrar" autofocus>
                    </form>
                </div>
            </div>
        </div>
    </div>

</body>
</html>