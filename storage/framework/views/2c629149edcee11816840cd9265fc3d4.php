<?php $__env->startSection("contenido"); ?>
<div class="container">
    <div class="row">
        <div class="col">
            <h2>Actualizar producto</h2>

            <form action="<?php echo e(route('producto.update', $producto->id)); ?>" method="post">
                <?php echo csrf_field(); ?>
                <?php echo method_field("put"); ?>

                <div class="form-group">
                    <label for="nombre">Nombre</label>
                    <input type="text" class="form-control" id="nombre" name="nombre" value="<?php echo e($producto->nombre); ?>" required>
                </div>

                <div class="form-group">
                    <label for="precio">Precio</label>
                    <input type="number" class="form-control" id="precio" name="precio" step="0.01" value="<?php echo e($producto->precio); ?>">
                </div>

                <div class="form-group">
                    <label for="stock">Stock</label>
                    <input type="number" class="form-control" id="stock" name="stock" value="<?php echo e($producto->stock); ?>" required>
                </div>

                <button class="btn btn-warning mt-3">Actualizar</button>

                <a href="<?php echo e(route('producto.index')); ?>" class="btn btn-info mt-3">Regresar</a>
            </form>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make("layouts.main", array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/html/laravel/crud/resources/views/crud/edit.blade.php ENDPATH**/ ?>