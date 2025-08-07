

<?php $__env->startSection('title', 'Détails employé'); ?>

<?php $__env->startSection('content'); ?>
    <h2 class="text-xl font-bold mb-4">Détails de l'employé</h2>

    <div class="bg-white p-6 rounded shadow w-1/2">
        <p><strong>Nom :</strong> <?php echo e($employe->nom); ?></p>
        <p><strong>Prénom :</strong> <?php echo e($employe->prenom); ?></p>
        <p><strong>Email :</strong> <?php echo e($employe->email); ?></p>
        <p><strong>Poste :</strong> <?php echo e($employe->poste); ?></p>
        <p><strong>Salaire :</strong> <?php echo e(number_format($employe->salaire, 2, ',', ' ')); ?> €</p>
        <p><strong>Date d'embauche :</strong> <?php echo e($employe->date_embauche->format('d/m/Y')); ?></p>

        <?php if($employe->photo): ?>
            <div class="mt-4">
                <strong>Photo :</strong><br>
                <img src="<?php echo e(asset('storage/photos/' . $employe->photo)); ?>" 
                     alt="Photo de <?php echo e($employe->nom); ?>" 
                     class="w-32 h-32 rounded object-cover">
            </div>
        <?php endif; ?>
    </div>

    <div class="mt-6 space-x-2">
        <a href="<?php echo e(route('admin.employes.index')); ?>" class="bg-gray-600 text-white px-4 py-2 rounded">⬅ Retour</a>
        <a href="<?php echo e(route('admin.employes.edit', $employe)); ?>" class="bg-yellow-500 text-white px-4 py-2 rounded">✏ Modifier</a>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\gestion_employes\resources\views/admin/employes/show.blade.php ENDPATH**/ ?>