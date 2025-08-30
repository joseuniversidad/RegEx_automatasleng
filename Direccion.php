<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Validación MAC</title>
  <style>
    body {
      background-color: yellow;
      font-family: Arial, sans-serif;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }
    .ventana {
      background: #fff;
      padding: 20px;
      border-radius: 5px;
      box-shadow: 0 0 8px rgba(0,0,0,0.4);
      width: 350px;
      text-align: center;
    }
    .campo {
      margin: 10px 0;
    }
    input[type="text"] {
      width: 80%;
      padding: 5px;
      text-align: center;
    }
    button {
      padding: 5px 10px;
      margin: 5px;
    }
  </style>
</head>
<body>
  <div class="ventana">
    <form method="post">
      <div class="campo">
        <label for="mac">MAC address</label><br>
        <input type="text" name="mac" id="mac" placeholder="Ej: 1C-6F-65-38-B5-20" 
          value="<?php if(isset($_POST['mac'])) echo htmlspecialchars($_POST['mac']); ?>">
        <button type="submit" name="buscar">Lookup</button>
      </div>

      <div class="campo">
        <label>Manufacturer</label><br>
        <input type="text" id="fabricante" readonly
          value="<?php if(isset($fabricante)) echo $fabricante; ?>">
      </div>

      <div class="campo">
        <input type="text" id="macDosPuntos" readonly
          value="<?php if(isset($macDosPuntos)) echo $macDosPuntos; ?>">
      </div>

      <div class="campo">
        <button type="submit" name="cerrar">Close</button>
      </div>
    </form>
  </div>

  <?php
  if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['buscar'])) {
      $mac = strtoupper(trim($_POST['mac']));

      // Expresión regular para validar formato MAC con guiones (XX-XX-XX-XX-XX-XX)
      $expresionMac = "/^([0-9A-F]{2})(-([0-9A-F]{2})){5}$/";

      if (preg_match($expresionMac, $mac)) {
          if ($mac === "1C-6F-65-38-B5-20") {
              $fabricante = "UNIVERSIDAD MARIANO GÁLVEZ DE GUATEMALA";
              $macDosPuntos = str_replace("-", ":", $mac);
          } else {
              echo "<script>alert('Compruebe que la dirección MAC sea la correcta.');</script>";
              echo "<script>
                document.getElementById('mac').value='';
                document.getElementById('fabricante').value='';
                document.getElementById('macDosPuntos').value='';
              </script>";
          }
      } else {
          echo "<script>alert('Compruebe que la dirección MAC sea la correcta.');</script>";
          echo "<script>
            document.getElementById('mac').value='';
            document.getElementById('fabricante').value='';
            document.getElementById('macDosPuntos').value='';
          </script>";
      }
  }

  // Botón Close para limpiar los campos
  if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['cerrar'])) {
      echo "<script>
        document.getElementById('mac').value='';
        document.getElementById('fabricante').value='';
        document.getElementById('macDosPuntos').value='';
      </script>";
  }
  ?>
</body>
</html>
