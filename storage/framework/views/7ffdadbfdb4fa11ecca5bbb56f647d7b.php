

<?php $__env->startSection('title', 'Liste des Managers'); ?>

<?php $__env->startSection('content'); ?>
<div class="container mx-auto px-4 py-6">
    <h1 class="text-3xl font-bold mb-6">Liste des Managers</h1>

    <a href="<?php echo e(route('admin.managers.create')); ?>" class="bg-blue-600 text-white px-4 py-2 rounded mb-4 inline-block">Ajouter un manager</a>

    <?php if(session('success')): ?>
        <div class="bg-green-200 text-green-800 p-2 rounded mb-4">
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    <table class="min-w-full bg-white">
        <thead>
            <tr>
                <th class="py-2 px-4 border-b">Nom</th>
                <th class="py-2 px-4 border-b">Prénom</th>
                <th class="py-2 px-4 border-b">Email</th>
                <th class="py-2 px-4 border-b">Password</th>
                <th class="py-2 px-4 border-b">departement</th>
            </tr>
        </thead>
        <tbody>
            <?php $__currentLoopData = $managers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $manager): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <td class="py-2 px-4 border-b"><?php echo e($manager->nom); ?></td>
                <td class="py-2 px-4 border-b"><?php echo e($manager->prenom); ?></td>
                <td class="py-2 px-4 border-b"><?php echo e($manager->email); ?></td>
                <td class="py-2 px-4 border-b"><?php echo e($manager->password); ?></td>
                <td class="py-2 px-4 border-b"><?php echo e($manager->departement); ?></td>
                
                <td class="py-2 px-4 border-b">
                    <a href="<?php echo e(route('admin.managers.edit', $manager->id)); ?>" class="text-blue-600 hover:underline mr-2">Modifier</a>
                    <form action="<?php echo e(route('admin.managers.destroy', $manager->id)); ?>" method="POST" class="inline-block" onsubmit="return confirm('Supprimer ce manager ?')">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>
                        <button type="submit" class="text-red-600 hover:underline">Supprimer</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>

    <div class="mt-4">
        <?php echo e($managers->links()); ?>

    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\gestion_employes\resources\views/admin/managers/index.blade.php ENDPATH**/ ?>