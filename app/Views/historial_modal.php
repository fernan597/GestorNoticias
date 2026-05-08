<?php 

$estados = [
    0 => 'Creación',
    1 => 'Borrador',
    2 => 'Lista para validación',
    3 => 'Para corrección',
    4 => 'Publicada',
    5 => 'Expirada',
    6 => 'Anulada'
];

?>
<div class="row">
    <div class="col-md-12">
        <?php foreach($historial as $info){?>
        <p>Usuario : <?php echo $info['nombre']?></p>
         <p>
                Estado anterior : 
                <?= $estados[$info['estado_anterior']] ?>
            </p>

            <p>
                Estado nuevo : 
                <?= $estados[$info['estado_nuevo']] ?>
            </p>
        <p>Fecha : <?php echo $info['fecha']?></p>
        <br><hr><br>
    <?php } ?>
    </div>
</div>