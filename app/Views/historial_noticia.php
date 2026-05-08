<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Inicio</title>
 <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css" integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">
<style>
body {
    margin: 0;
    font-family: Arial, sans-serif;
    display: flex;
}

/* SIDEBAR */
.sidebar {
    width: 220px;
    height: 100vh;
    background-color: #1e1e2f;
    color: white;
    padding-top: 20px;
}

/* TITULO */
.sidebar h2 {
    text-align: center;
    margin-bottom: 30px;
}

/* MENU */
.menu {
    list-style: none;
    padding: 0;
}

.menu li {
    margin: 15px 0;
}

/* BOTONES */
.menu a {
    display: block;
    text-decoration: none;
    color: white;
    padding: 12px 20px;
    transition: 0.3s;
}

.menu a:hover {
    background-color: #34344a;
}

/* CONTENIDO */
.content {
    flex: 1;
    padding: 20px;
}
</style>
</head>

<body>


<div class="content">
    
        <?php foreach($historial as $info){?>
        <p>Usuario : <?php echo $info['nombre']?></p>
        <p>Accion : </p>
        <p>Estado anterior : <?php echo $info['estado_anterior']?></p>
        <p>Estado nuevo : <?php echo $info['estado_nuevo']?></p>
        <p>Fecha : <?php echo $info['fecha']?></p>
        <br><hr><br>
    <?php } ?>
      

    
</div>
</body>
</html>
