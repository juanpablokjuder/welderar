<?php
  require '../app.php';
  if($_SERVER['REQUEST_METHOD'] === "POST"){
    $response = callApi("login/admin",'POST',['email'=>$_POST['email'] ?? '', 'pass' => $_POST['pass'] ?? '']);
    if(isset($response["Respuesta"]) && $response["Respuesta"] == "OK"){
      $_SESSION['usuario'] = $response['Data'];
      header('Location: /Admin/Inicio');
      die;
    }
      header('Location: /Admin/Login');
      die;
  }
?>
<div>
<form class="cont-login" action="/Admin/app/views/Login.php" method="POST">
    <div>
      <h2>Inicio de Sesion</h2>
    </div>
    <div>
      <input type="email" name="email" placeholder="Email">
    </div>
    <div>
      <input type="password" name="pass" placeholder="Contraseña">
    </div>
    <div>
      <button type="submit" class="btn btn-dark">Iniciar Sesion</button>
    </div>
</form>
</div>
<?php
// var_dump($_SESSION);
  
?>
<script>
   
</script>