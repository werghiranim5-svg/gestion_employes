

<?php $__env->startSection('title', 'Dashboard Manager'); ?>

<?php $__env->startSection('content'); ?>
<div class="container mx-auto px-4 py-6">

    <h1 class="text-3xl font-bold mb-6">Dashboard Manager</h1>

    
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white rounded shadow p-6 text-center">
            <h2 class="text-xl font-semibold mb-2">Demandes en attente</h2>
            <p class="text-4xl font-bold text-indigo-600"><?php echo e($demandesEnAttente); ?></p>
        </div>
        <div class="bg-white rounded shadow p-6 text-center">
            <h2 class="text-xl font-semibold mb-2">Demandes validées</h2>
            <p class="text-4xl font-bold text-green-600"><?php echo e($demandesValidees); ?></p>
        </div>
        <div class="bg-white rounded shadow p-6 text-center">
            <h2 class="text-xl font-semibold mb-2">Demandes refusées</h2>
            <p class="text-4xl font-bold text-red-600"><?php echo e($demandesRefusees); ?></p>
        </div>
    </div>

    
    <h2 class="text-2xl font-semibold mb-4">Dernières demandes en attente</h2>

    <?php if($dernieresDemandes->isEmpty()): ?>
        <p>Aucune demande en attente.</p>
    <?php else: ?>
        <table class="min-w-full bg-white rounded shadow overflow-hidden">
            <thead class="bg-indigo-600 text-white">
                <tr>
                    <th class="py-3 px-6 text-left">Employé</th>
                    <th class="py-3 px-6 text-left">Dates</th>
                    <th class="py-3 px-6 text-left">Motif</th>
                    <th class="py-3 px-6 text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $dernieresDemandes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $demande): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr class="border-b hover:bg-gray-100">
                        <td class="py-3 px-6"><?php echo e($demande->employe->user->name ?? 'N/A'); ?></td>
                        <td class="py-3 px-6">
                            <?php echo e(\Carbon\Carbon::parse($demande->date_debut)->format('d/m/Y')); ?> -
                            <?php echo e(\Carbon\Carbon::parse($demande->date_fin)->format('d/m/Y')); ?>

                        </td>
                        <td class="py-3 px-6"><?php echo e($demande->motif); ?></td>
                        <td class="py-3 px-6 text-center space-x-2">
                            <form action="<?php echo e(route('manager.demandes.valider', $demande->id)); ?>" method="POST" class="inline">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('PUT'); ?>
                                <button type="submit" class="bg-green-600 hover:bg-green-700 text-white py-1 px-3 rounded">Valider</button>
                            </form>
                            <form action="<?php echo e(route('manager.demandes.refuser', $demande->id)); ?>" method="POST" class="inline">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('PUT'); ?>
                                <button type="submit" class="bg-red-600 hover:bg-red-700 text-white py-1 px-3 rounded">Refuser</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    <?php endif; ?>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\gestion_employes\resources\views/manager/dashboard.blade.php ENDPATH**/ ?>