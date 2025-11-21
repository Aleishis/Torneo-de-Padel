<?php

//include one es para incluir el archivo en esa linea como si fuera parte del codigo, solo una vez
include_once("modulos/db.php");

$resultado = $con->query("SELECT * FROM jugadores");



$rows = "";

while ($jugador = $resultado->fetch_assoc()){
    $rows.= 
    "
    
    <tr>
      <th scope='row'>$jugador[id]</th>
      <td>$jugador[nombre]</td>
      <td>$jugador[correo]</td>
      <td>$jugador[edad]</td>
      <td style='text-align:center;'>
        <a class='btn-success btn' href='editar.php?id=$jugador[id]'><i class='bi bi-pencil-square'></i></a>
        /
        <a class='btn-warning btn' href='eliminar.php?id=$jugador[id]'><i class='bi bi-trash'></i></a>
      </td>
      
    </tr>";
}

$con->close();

?>

<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>jugadores</title>
    <!--Bootstrap-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <!--Bootstrap icons-->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
  </head>
<body>
    <!--isset() retorna true si la variable existe-->
    <?php if(isset($_GET["eliminado"])){ ?>
      <div class="alert alert-success">
        EL USUSARIO FUE ELIMINADO CORRECTAMENTE
      </div>
    <?php } ?>


    <table class="table table-striped table-dark table-hover table-activate table-bordered center-text">
  <thead>
    <tr>
      <th scope="col">#</th>
      <th scope="col">Nombre</th>
      <th scope="col">Correo</th>
      <th scope="col">Edad</th>
      <th scope='col'>Acciones</th>
    </tr>
  </thead>
  <tbody>

    <?= $rows; ?>

  </tbody>
</table>

<!-- Button trigger modal -->
<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#agregarModal">
  Agregar Jugador
</button>

<!-- Modal -->
<div class="modal fade" id="agregarModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">Agregar Jugador</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form>
          <div class="form-group">
            <label for="nombre">Nombre</label>
            <input type="text" name="nombre" id="nombre">
          </div>
          <div class="form-group">
            <label for="correo">Correo</label>
            <input type="text" name="correo" id="correo">
          </div>
          <div class="form-group">
            <label for="telefono">Telefono</label>
            <input type="text" name="telefono" id="telefono">
          </div>
          <div class="form-group">
            <label for="nivel">Nivel</label>
            <input type="number" name="nivel" id="nivel">
          </div>
          <div class="form-group">
            <label for="ciudad">Ciudad</label>
            <input type="text" name="ciudad" id="ciudad">
          </div>
          <div class="form-group">
            <label for="edad">Edad</label>
            <input type="number" name="edad" id="edad">
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
        <button type="button" class="btn btn-primary">Guardar</button>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>



<style> 

  .center-text{text-align:center;} 

</style>