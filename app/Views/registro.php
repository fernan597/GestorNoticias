<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css" integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">
    <style>
        body {
           
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .login-card {
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0px 10px 25px rgba(0,0,0,0.2);
            width: 100%;
            max-width: 400px;
        }

        .login-card h2 {
            text-align: center;
            margin-bottom: 25px;
        }

        .btn-custom {
            width: 100%;
            border-radius: 10px;
            padding: 10px;
            font-weight: bold;
        }
        small{
            color: red;
        }
    </style>
</head>
<body>
    <div class="login-card">
        <h2>Registrarse</h2>
            <form action="<?php echo base_url()?>registro" method="POST">
        <div class="form-group">
            <label for="exampleInputEmail1">Email </label>
            <input type="email" name="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" required>
            <small><?php if(isset($error)) echo $error; 
            ?></small>
        </div>
        <div class="form-group">
            <label for="exampleInputPassword1">Contraseña</label>
            <input type="password" name="password" class="form-control" id="exampleInputPassword1" required>
        </div>
        <div class="form-group">
            <label for="exampleInputPassword1">Nombre</label>
            <input type="text" name="nombre" class="form-control" required>
            <small><?php if(isset($errorNombre)) echo $errorNombre; ?></small>
        </div>
        <div class="form-group">
            <label>Selecciona tu rol o roles:</label><br>
            <small><?php if(isset($errorRol)) echo $errorRol; ?></small>
            <input type="checkbox" name="rol1" value="1" >
            <label >Editor</label>
            <input type="checkbox"  name="rol2" value="2" >
            <label >Validador</label>
        </div>
        <button type="submit" class="btn btn-primary btn-custom">Enviar</button>
        </form>
</div>
</body>
</html>