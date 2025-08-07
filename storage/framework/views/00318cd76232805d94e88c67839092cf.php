
<?php $__env->startSection('title', 'Liste des employés'); ?>
<?php $__env->startSection('content'); ?>
    <h2 class="text-xl font-bold mb-4">Employés</h2>

    <a href="<?php echo e(route('admin.employes.create')); ?>" class="bg-blue-500 text-white px-4 py-2 rounded mb-4 inline-block">Ajouter un employé</a>

    <table class="w-full bg-white rounded shadow">
    <thead>
        <tr>
            <th>Nom</th>
            <th>prenom</th>
            <th>email</th>
            <th>password</th>
            <th>poste</th>
            <th>salaire</th>
            <th>date_embauche</th>
            <th>photo</th>
            <th>departement</th>
            
        </tr>
    </thead>
    <tbody>
        <?php $__currentLoopData = $employes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $employe): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <tr>
            <td><?php echo e($employe->nom); ?> </td>
            <td><?php echo e($employe->prenom); ?></td>
            <td><?php echo e($employe->email); ?></td>
            <td><?php echo e($employe->password); ?></td>
            <td><?php echo e($employe->poste); ?> </td>
            <td><?php echo e($employe->salaire); ?></td>
            <td><?php echo e($employe->date_embauche); ?></td>
            <td><?php echo e($employe->photo); ?></td>
            <td><?php echo e($employe->departement); ?></td>

            <td>
                <a href="<?php echo e(route('admin.employes.show', $employe->id)); ?>" class="btn btn-info btn-sm">Voir</a>
                <a href="<?php echo e(route('admin.employes.edit', $employe->id)); ?>" class="btn btn-warning btn-sm">Modifier</a>
                <form action="<?php echo e(route('admin.employes.destroy', $employe->id)); ?>" method="POST" style="display:inline">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('DELETE'); ?>
                    <button onclick="return confirm('Confirmer la suppression ?')" class="btn btn-danger btn-sm">Supprimer</button>
                </form>
            </td>
        </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </tbody>
</table>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\gestion_employes\resources\views/admin/employes/index.blade.php ENDPATH**/ ?>