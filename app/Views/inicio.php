<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Inicio</title>
 <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css" integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">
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

/* CONTENIDO */
.content {
    flex: 1;
    padding: 20px;
}
/* CARDS PERSONALIZADAS */

.news-card {
    border: none;
    border-radius: 18px;
    overflow: hidden;
    background: #ffffff;
    box-shadow: 0 6px 18px rgba(15, 23, 42, 0.08);
    transition: all 0.25s ease;
}

.news-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 10px 24px rgba(15, 23, 42, 0.15);
}

.news-card img {
    height: 100%;
    object-fit: cover;
}

.news-card .card-body {
    padding: 1.3rem;
}

.news-card .card-title {
    font-weight: 700;
    color: var(--primary-dark);
    margin-bottom: 0.8rem;
}

.news-card .card-text {
    color: #475569;
}

.news-card .badge {
    padding: 0.5rem 0.8rem;
    border-radius: 30px;
    font-size: 0.75rem;
}

.news-card .badge-primary {
    background-color: var(--primary-accent);
}

.news-card .badge-secondary {
    background-color: #0f172a;
}

.news-card a {
    color: var(--primary-accent);
    font-weight: 600;
    text-decoration: none;
}

.news-card a:hover {
    text-decoration: underline;
}

/* BOTON INFO */

.btn-info-modal {
    background: var(--primary-accent);
    border: none;
    border-radius: 8px;
    padding: 0.45rem 1rem;
    font-weight: 600;
    transition: all 0.2s;
}

.btn-info-modal:hover {
    background: #2563eb;
    transform: scale(1.03);
}

/* CONTENEDOR DE LAS CARDS */

.cards-container {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(500px, 1fr));
    gap: 24px;
}

/* --- ESTILOS PERSONALIZADOS PARA EL MODAL --- */

/* Contenedor principal: Bordes redondeados y sin bordes toscos */
.modal-content {
    border-radius: 12px;
    border: none;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
    overflow: hidden; /* Para que el header respete el redondeado */
}

/* Encabezado: Usando el azul oscuro del sidebar */
.modal-header {
    background-color: var(--primary-dark);
    color: var(--text-on-dark);
    border-bottom: 2px solid var(--primary-accent);
    padding: 1.2rem 1.5rem;
}

.modal-title {
    font-weight: 600;
    letter-spacing: 0.5px;
    display: flex;
    align-items: center;
    gap: 10px;
}

/* Botón de cerrar (X) */
.modal-header .close {
    color: var(--text-on-dark);
    opacity: 0.8;
    text-shadow: none;
    transition: all 0.2s;
}

.modal-header .close:hover {
    opacity: 1;
    transform: scale(1.1);
}

/* Cuerpo del modal */
.modal-body {
    background-color: #ffffff;
    color: #334155;
    font-size: 0.95rem;
    line-height: 1.6;
}

/* Pie del modal */
.modal-footer {
    background-color: #f8fafc;
    border-top: 1px solid #e2e8f0;
    padding: 1rem;
}

/* Botones personalizados dentro del modal */
.btn-modal-close {
    background-color: #94a3b8;
    color: white;
    border: none;
    padding: 0.5rem 1.2rem;
    border-radius: 6px;
    font-weight: 500;
    transition: background 0.2s;
}

.btn-modal-close:hover {
    background-color: #64748b;
    color: white;
}

.btn-modal-primary {
    background-color: var(--primary-accent);
    color: white;
    border: none;
    padding: 0.5rem 1.2rem;
    border-radius: 6px;
    font-weight: 500;
    box-shadow: 0 4px 6px rgba(59, 130, 246, 0.2);
}

.btn-modal-primary:hover {
    background-color: #2563eb;
    color: white;
    box-shadow: 0 6px 8px rgba(59, 130, 246, 0.3);
}

/* Estilo para el Spinner de carga */
.spinner-border.text-primary {
    color: var(--primary-accent) !important;
}
/* MENSAJE SIN NOTICIAS */

.empty-state {
    background: #ffffff;
    border-radius: 18px;
    padding: 3rem 2rem;
    text-align: center;
    box-shadow: 0 6px 18px rgba(15, 23, 42, 0.08);
    border: 1px solid #e2e8f0;
    max-width: 600px;
    margin: 3rem auto;
}

.empty-state h3 {
    color: var(--primary-dark);
    font-weight: 700;
    margin-bottom: 1rem;
}

.empty-state p {
    color: #64748b;
    font-size: 1rem;
    margin-bottom: 0;
}

</style>
</head>

<body>

<?php if (!session()->get('isLoggedIn')){?>
    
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
            <li ><a href="<?php echo base_url('/crear_noticia')?>">Redactar</a></li>
            <li class="active"><a href="#">Mis Noticias</a></li>
            <?php if(isset($validador)) {?>
            <li><a href="<?php echo base_url('validar_noticia')?>">Noticias para validar</a></li>
            <?php } ?>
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
    <div class="cards-container">
    <?php if(isset($noticias)){ ?>
    <?php foreach($noticias as $noti){ ?>
    <div class="card news-card">
  <div class="row no-gutters">
    <div class="col-md-4">
      <?php if(!empty($noti['imagen'])){ ?>

    <img src="<?= base_url($noti['imagen']) ?>"  class="card-img" alt="Imagen noticia">

<?php } else { ?>

    <img src="<?= base_url('assets/sinimages.png') ?>"  class="card-img" alt="Imagen por defecto">

<?php } ?>
    </div>
    <div class="col-md-8">
      <div class="card-body">
        <h5 class="card-title"><?php echo $noti['titulo'];?></h5>
        <p class="card-text"><?php echo $noti['descripcion'];?></p>
        <p class="card-text"><?php switch($noti['id_estado']){
            case 1 : echo '<span class="badge badge-pill badge-primary">Borrador</span>  <a href='.base_url('/editar_noticia/'.$noti['id_noticia']).'>Editar</a>'; 
             break;
           
            case 3 : echo 'Para correccion <a href='.base_url('/editar_noticia/'.$noti['id_noticia']).'>Modificar</a>';
                        
                break;
            case 4 : echo '<span class="badge badge-pill badge-secondary">Publicada</span>';
                    ?> <p class="card-text"><small class="text-muted"> publicado el :<?php echo $noti['fechaPublicada']?></small></p>
                <?php break;
            case 5 : 'Expirada';

                break;
            case 6 : echo 'Anulada';

                break;
            ?>
        <?php } ?></p>
        <p class="card-text"><small class="text-muted">creado el :<?php echo $noti['fechaCreada']?></small></p>
       <button type="button" class="btn btn-secondary btn-info-modal" data-id="<?= $noti['id_noticia'] ?>">Info</button>
      </div>
    </div>
  </div>
</div>

<?php } ?>

<?php }else{ ?>
    <div class="empty-state">
    <h3>No hay noticias para mostrar</h3>
    <p>
        Cuando existan noticias disponibles aparecerán aquí.
    </p>
</div>
    <?php } ?>
</div>
</div>
    <!-- Modal de Bootstrap -->
<div class="modal fade" id="modalNoticia" tabindex="-1" role="dialog" aria-labelledby="modalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered" role="document"> 
    <div class="modal-content">
      
      <!-- Encabezado -->
      <div class="modal-header">
        <h5 class="modal-title" id="modalLabel">
           Detalle de la Noticia
        </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>

      <!-- Cuerpo (Contenido AJAX) -->
      <div class="modal-body" id="contenidoModal">
        <div class="text-center py-5">
            <div class="spinner-border text-primary" role="status">
                <span class="sr-only">Cargando...</span>
            </div>
            <p class="mt-3 text-muted font-italic">Obteniendo información de la base de datos...</p>
        </div>
      </div>

      <!-- Pie -->
      <div class="modal-footer">
        <button type="button" class="btn-modal-close" data-dismiss="modal">Cerrar</button>
        
      </div>

    </div>
  </div>
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- 2. Luego Popper (necesario para Bootstrap 4) -->
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js"></script>

<!-- 3. Después el JS de Bootstrap (el que contiene la función .modal) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/js/bootstrap.min.js"></script>
<script>
$(document).ready(function() {
    $('.btn-info-modal').on('click', function() {
        var idNoticia = $(this).data('id');
        
        // Abrimos el modal
        $('#modalNoticia').modal('show');
        $('#contenidoModal').html('<div class="text-center">Cargando...</div>');

        // Petición AJAX
        $.ajax({
            url: '<?= base_url("historial_noticia/") ?>' + idNoticia,
            type: 'GET',
            success: function(response) {
                // Insertamos la respuesta en el cuerpo del modal
                $('#contenidoModal').html(response);
            },
            error: function() {
                $('#contenidoModal').html('<p class="text-danger">Error al cargar la información.</p>');
            }
        });
    });
});
</script>
</body>
</html>