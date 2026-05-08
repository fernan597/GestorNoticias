<!DOCTYPE html>
<html lang="en" >
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css" integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bulma@1.0.4/css/bulma.min.css">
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
    <?php session()->destroy(); ?>
    <div class="login-card">
        <h2 class="title">Iniciar Sesion</h2>
            <form action="<?php echo base_url('/login')?>" method="POST">
        <div class="form-group">
            <label for="exampleInputEmail1"><p class="subtitle is-5"> Email</p></label>
            <input type="email" name="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" required>
        </div>
        <div class="form-group">
            <label for="exampleInputPassword1"><p class="subtitle is-5">Contraseña</p></label>
            <input type="password" name="password" class="form-control" id="exampleInputPassword1" required>
        </div>
        <small><?php if(isset($error)) echo $error ?></small>
        <hr>
        <button type="submit" class="button is-link is-rounded">Ingresar</button> 
        <button class="button is-info is-rounded"><p><a href="<?php echo base_url('/registro')?>">Registrarse</a></p></button>
      
       
        </form>
        
</div>

</body>
</html>