<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css" integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bulma@1.0.4/css/bulma.min.css">
    <style>
     :root {
            --primary-dark: #1e293b;
            --primary-accent: #3b82f6;
            --text-on-dark: #f8fafc;
            --bg-main: #f1f5f9;
        }

        body {
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            background-color: var(--bg-main);
            min-height: 100vh;
        }

        /* SIDEBAR CORREGIDO */
        .sidebar {
            width: 260px;
            min-height: 100vh;
            background-color: var(--primary-dark);
            color: var(--text-on-dark);
            display: flex;
            flex-direction: column;
            box-shadow: 4px 0 10px rgba(0, 0, 0, 0.1);
            position: sticky;
            top: 0;
        }

        .sidebar-header {
            padding: 2rem;
            font-size: 1.5rem;
            font-weight: 700;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .logo span {
            color: var(--primary-accent);
        }

        .sidebar-nav {
            flex-grow: 1;
            padding: 1rem 0;
        }

        .sidebar-nav ul {
            list-style: none;
            padding: 0;
        }

        .sidebar-nav li a {
            display: block;
            padding: 0.8rem 2rem;
            color: #94a3b8;
            text-decoration: none;
            transition: all 0.2s;
            border-left: 4px solid transparent;
        }

        .sidebar-nav li a:hover, .sidebar-nav li.active a {
            background-color: rgba(255, 255, 255, 0.05);
            color: white;
            border-left-color: var(--primary-accent);
        }

        /* CONTENIDO CENTRADO */
        .content {
            flex: 1;
            display: flex;
            justify-content: center; /* Centra horizontalmente */
            align-items: center;     /* Centra verticalmente */
            padding: 40px;
        }

        /* CUADRO DEL FORMULARIO (ESTILO BULMA CARD) */
        .form-container {
            background: white;
            padding: 2.5rem;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
            width: 100%;
            max-width: 600px; /* Tamaño ideal del formulario */
        }

        .form-title {
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 1.5rem;
            color: var(--primary-dark);
            border-bottom: 2px solid var(--bg-main);
            padding-bottom: 10px;
        }

        .form-group label {
            font-weight: 600;
            color: #4a5568;
        }
        small{
            color:red;
        }
           /* BOTON SALIR */
.logout-btn {
    margin-top: auto;
}

.logout-btn a {
    display: block;
    padding: 0.8rem 2rem;
    background-color: rgba(239, 68, 68, 0.15);
    color: #f87171 !important;
    text-decoration: none;
    border-left: 4px solid transparent;
    transition: all 0.2s;
    font-weight: 500;
}

.logout-btn a:hover {
    background-color: rgba(239, 68, 68, 0.25);
    color: #ffffff !important;
    border-left-color: #ef4444;
}
</style>
</head>
<body>
    <?php if (!session()->get('isLoggedIn')){ ?>
    
    <div style="width: 100%; height: 100vh; display: flex; align-items: center; justify-content: center; background: #f8f9fa; position: fixed; top: 0; left: 0; z-index: 9999;">
        <div style="text-align: center; padding: 40px; background: white; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
            <h2 style="color: #333;"> Acceso Restringido</h2>
            <p style="color: #666;">Debes iniciar sesión para ver este contenido.</p>
            <br>
            <a href="<?= base_url('login') ?>" style="padding: 10px 25px; background: #007bff; color: white; text-decoration: none; border-radius: 5px; font-weight: bold;">
                Ir al Login
            </a>
        </div>
    </div>

    <?php exit();  ?>

<?php } ?>
<aside class="sidebar">
    <div class="sidebar-header">
        <span class="logo">News<span>Paper</span></span>
    </div>
    <nav class="sidebar-nav">
        <ul>
            <li><a href="<?php echo base_url('/crear_noticia')?>">Redactar</a></li>
            <li><a href="<?php echo base_url('inicio')?>">Mis Noticias</a></li>
            <li class="active"><a href="#">Editar</a></li>
            <li class="separator" style="margin: 1rem 0; border-top: 1px solid rgba(255,255,255,0.1)"></li>
              <li class="logout-btn">
                <a href="<?php echo base_url('login') ?>">
                ⏻ Salir
                </a>
            </li>
        </ul>
    </nav>
</aside>

<div class="content">
    <!-- El cuadro del formulario -->
    <div class="form-container">
        <h2 class="form-title">Editar Noticia</h2>
        
        <form action="<?php echo base_url('/editar_noticia')?>" method="POST" enctype="multipart/form-data">

            <div class="form-group">
                <label>Título de la noticia</label>
                <input class="form-control" name="titulo" type="text" value="<?php echo $noticia['titulo'] ?>" minlength="10" maxlength="100" required>
            </div>

            <div class="form-group">
                <label>Descripción detallada</label>
                <textarea class="form-control" name="descripcion" rows="4" placeholder="Escriba el contenido aquí..." minlength="50" required><?php echo $noticia['descripcion'] ?></textarea>
            </div>
            <input type="hidden" name="imagen_actual" value="<?php echo $noticia['imagen'] ?>">
            <div class="form-group">
                <label>Imagen de portada</label>
                <div class="custom-file">
                    <input type="file" name="imagen" class="custom-file-input" id="inputGroupFile01" >
                    <label class="custom-file-label" for="inputGroupFile01">Seleccionar archivo</label>
                </div>
                <small><?php if(isset($error)) echo $error ?></small>
            </div>
              <div class="form-group">
                    <label>Estado: </label>
                    <select  name="estado_noticia"  >
                        <option value="1" >Borrador</option>
                        <option value="2" >Lista para validar</option>
                        <?php if($noticia['id_estado'] != 3 ){ ?>
                            <option value="6">Anulada</option>
                        <?php } ?>
                    </select>
                </div>
            <hr>
            <?php if(!empty($noticia['comentario_validador'])){ ?>

            <div class="alert alert-warning">
                <strong>Observaciones del validador:</strong><br>
                <?= $noticia['comentario_validador'] ?>
            </div>

            <?php } ?>
            <div class="field is-grouped is-grouped-right">
                <p class="control">
                    <button type="submit" class="button is-link">
                        <strong>Guardar Publicación</strong>
                    </button>
                </p>
                <p class="control">
                    <a href="<?php echo base_url('inicio')?>" class="button is-light">Cancelar</a>
                </p>
            </div>
            <input type="hidden" name="id" value="<?php echo  $noticia['id_noticia']?>">
            <input type="hidden" name="id_estado" value="<?php echo  $noticia['id_estado']?>">
        </form>
    </div>
</div>

</body>
</html>
