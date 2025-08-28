<!DOCTYPE html>
<!--
To change this license header, choose License Headers in Project Properties.
To change this template file, choose Tools | Templates
and open the template in the editor.
-->
<html>
<head>
   <meta charset="UTF-8">
   <title></title>
</head>
<body>
<?php
// EXPRESIONES REGULARES

$saludo = "AL SISTEMA DE EXPRESIONES REGULARES";

$regex = "/^[a-zñ\sA-ZÑ\d]+$/";
if (isset($_POST['btnEnviar'])) {
   if (preg_match($regex, $_POST['texto'])) {
       $resultado = "<span style='color:green'>✓</span>";
       $str = preg_replace('/[\s]+/', "", $_POST['texto']);
   } else {
       $resultado = "<span style='color:red'>✗</span>";
   }
}

?>

<form method="POST">
   <input type="text" name="texto" autofocus/>
   <input type="submit" name="btnEnviar" autofocus/>
  <!-- <?php if(isset($regex)) {echo '&nbsp;'.$regex.'';} ?> -->
   <?php echo '<br><br>BIENVENIDO ' . $saludo . ''; ?>
   <?php if(isset($str)) {echo '<br><br>&nbsp;'.$str.'';} ?>


</body>
</html>
