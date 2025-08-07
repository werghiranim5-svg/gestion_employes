

<?php $__env->startSection('title', 'Mes demandes de congé'); ?>

<?php $__env->startSection('content'); ?>
<div class="container mx-auto px-4 py-6">
    <h1 class="text-2xl font-bold mb-6">Mes demandes de congé</h1>

    <?php if(session('success')): ?>
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    <?php if($demandes->isEmpty()): ?>
        <p class="text-gray-600">Vous n’avez encore fait aucune demande de congé.</p>
    <?php else: ?>
        <table class="min-w-full border border-gray-200 rounded-lg shadow-sm">
            <thead class="bg-gray-100">
                <tr>
                    <th class="border px-4 py-2">Dates</th>
                    <th class="border px-4 py-2">Motif</th>
                    <th class="border px-4 py-2">État</th>
                    <th class="border px-4 py-2 text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $demandes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $demande): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr class="hover:bg-gray-50">
                    <td class="border px-4 py-2">
                        <?php echo e(\Carbon\Carbon::parse($demande->date_debut)->format('d/m/Y')); ?>

                        -
                        <?php echo e(\Carbon\Carbon::parse($demande->date_fin)->format('d/m/Y')); ?>

                    </td>
                    <td class="border px-4 py-2"><?php echo e($demande->motif); ?></td>
                    <td class="border px-4 py-2">
                        <?php
                            $etatColors = [
                                'en attente' => 'bg-gray-200 text-gray-800',
                                'validé' => 'bg-green-200 text-green-800',
                                'refusé' => 'bg-red-200 text-red-800',
                            ];
                        ?>
                        <span class="px-2 py-1 rounded text-sm <?php echo e($etatColors[$demande->etat] ?? 'bg-gray-200 text-gray-800'); ?>">
                            <?php echo e(ucfirst($demande->etat)); ?>

                        </span>
                    </td>
                    <td class="border px-4 py-2 text-center">
                        <a href="<?php echo e(route('employe.demandes.show', $demande->id)); ?>" class="text-blue-600 hover:underline">Voir</a>
                        
                        <?php if($demande->etat === 'en attente'): ?>
                            <form action="<?php echo e(route('employe.demandes.destroy', $demande->id)); ?>" method="POST" class="inline-block ml-2">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="text-red-600 hover:underline"
                                    onclick="return confirm('Voulez-vous annuler cette demande ?')">
                                    Annuler
                                </button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    <?php endif; ?>

    <div class="mt-4">
        <a href="<?php echo e(route('employe.demandes.create')); ?>" class="inline-block bg-blue-600 text-white px-6 py-3 rounded hover:bg-blue-700">
            Nouvelle demande de congé
        </a>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\gestion_employes\resources\views/employe/demandes/index.blade.php ENDPATH**/ ?>