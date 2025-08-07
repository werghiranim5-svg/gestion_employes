

<?php $__env->startSection('title', 'Dashboard Employé'); ?>

<?php $__env->startSection('content'); ?>
<div class="container mx-auto px-4 py-6 max-w-5xl">

    <h1 class="text-3xl font-bold mb-6">Bienvenue, <?php echo e($user->name); ?></h1>

    <!-- Informations personnelles -->
    <section class="bg-white shadow rounded p-6 mb-8">
        <h2 class="text-xl font-semibold mb-4">Informations personnelles</h2>
        <ul class="space-y-2 text-gray-700">
            <li><strong>Nom :</strong> <?php echo e($user->name); ?></li>
            <li><strong>Poste :</strong> <?php echo e($user->poste ?? 'Non renseigné'); ?></li>
            <li><strong>Email :</strong> <?php echo e($user->email); ?></li>
            <li><strong>Date d'embauche :</strong> <?php echo e($user->date_embauche ? $user->date_embauche->format('d/m/Y') : 'Non renseignée'); ?></li>
        </ul>
    </section>

    <!-- Résumé des congés -->
    <section class="bg-white shadow rounded p-6 mb-8">
        <h2 class="text-xl font-semibold mb-4">Mes demandes de congés récentes</h2>

        <?php if($conges->isEmpty()): ?>
            <p class="text-gray-600">Vous n'avez pas encore fait de demandes de congés.</p>
        <?php else: ?>
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr>
                        <th class="border-b px-4 py-2">Période</th>
                        <th class="border-b px-4 py-2">Motif</th>
                        <th class="border-b px-4 py-2">Statut</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $conges; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $conge): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td class="border-b px-4 py-2">
                            <?php echo e(\Carbon\Carbon::parse($conge->date_debut)->format('d/m/Y')); ?> - 
                            <?php echo e(\Carbon\Carbon::parse($conge->date_fin)->format('d/m/Y')); ?>

                        </td>
                        <td class="border-b px-4 py-2"><?php echo e($conge->motif); ?></td>
                        <td class="border-b px-4 py-2">
                            <?php if($conge->statut == 'en_attente'): ?>
                                <span class="text-yellow-500 font-semibold">En attente</span>
                            <?php elseif($conge->statut == 'approuve'): ?>
                                <span class="text-green-600 font-semibold">Approuvé</span>
                            <?php else: ?>
                                <span class="text-red-600 font-semibold">Refusé</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        <?php endif; ?>

        <div class="mt-4">
            <a href="<?php echo e(route('employe.demandes.create')); ?>" class="inline-block bg-blue-600 text-white px-5 py-2 rounded hover:bg-blue-700">
                Nouvelle demande de congé
            </a>
        </div>
    </section>

   

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\gestion_employes\resources\views/employe/dashboard.blade.php ENDPATH**/ ?>