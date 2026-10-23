<?php if (isset($component)) { $__componentOriginal23a33f287873b564aaf305a1526eada4 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal23a33f287873b564aaf305a1526eada4 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layout','data' => ['title' => 'Detail BAST']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Detail BAST']); ?>
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-slate-900">Berita Acara Serah Terima</h2>
            <p class="text-slate-600 text-sm mt-1">No. Dokumen: <span class="font-mono font-bold"><?php echo e($bast->document_number ?? $bast->code_ga); ?></span></p>
        </div>
        <span class="px-4 py-2 bg-<?php echo e($bast->statusBadgeColor()); ?>-100 text-<?php echo e($bast->statusBadgeColor()); ?>-800 rounded-full text-sm font-semibold">
            <?php echo e($bast->statusLabel()); ?>

        </span>
    </div>

    
    <div class="mb-6 flex gap-2">
        <a href="/bast/<?php echo e($bast->id); ?>/pdf" target="_blank" class="px-4 py-2 bg-slate-600 text-white rounded-lg hover:bg-slate-700 transition-colors font-medium text-sm flex items-center gap-2">
            📥 Download PDF
        </a>
        <?php if($bast->status === 'draft' && auth()->user()->role === 'it'): ?>
            <a href="/bast/<?php echo e($bast->id); ?>/edit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors font-medium text-sm flex items-center gap-2">
                ✏️ Edit
            </a>
            <form method="POST" action="/bast/<?php echo e($bast->id); ?>/sign-it-start" class="inline" onsubmit="return confirm('Lanjut ke penandatanganan IT?')">
                <?php echo csrf_field(); ?>
                <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors font-medium text-sm flex items-center gap-2">
                    ✓ Lanjut ke Penandatanganan
                </button>
            </form>
        <?php endif; ?>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <div class="lg:col-span-2">
            <?php if (isset($component)) { $__componentOriginal53747ceb358d30c0105769f8471417f6 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal53747ceb358d30c0105769f8471417f6 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.card','data' => ['class' => 'bg-white border-2 border-slate-300']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'bg-white border-2 border-slate-300']); ?>
                
                <div class="text-center border-b-2 border-slate-300 pb-4 mb-6">
                    <div class="text-3xl font-bold text-blue-600 mb-2">⬢ MISITEL</div>
                    <h1 class="text-xl font-bold text-slate-900">BERITA ACARA SERAH TERIMA</h1>
                    <p class="text-sm text-slate-600 mt-1">No. <?php echo e($bast->document_number ?? $bast->code_ga); ?></p>
                </div>

                
                <div class="space-y-4 text-sm">
                    
                    <div class="text-justify leading-relaxed text-slate-800">
                        <p class="mb-3">Pada hari ini, Kamis tanggal <?php echo e($bast->created_at->format('d F Y')); ?>, bertempat di Jakarta, kami yang bertanda tangan di bawah ini IT Department:</p>
                        <p>Dengan ini, menyerahkan <?php echo e($bast->assetCodeRequest->category); ?> kepada Sdr. <strong><?php echo e($bast->recipient->name); ?></strong> - berupa:</p>
                    </div>

                    
                    <div class="space-y-2 pl-4">
                        <div class="flex gap-3">
                            <span class="font-bold">-</span>
                            <div class="flex-1">
                                <span class="font-medium">Nama perangkat</span>
                                <span class="ml-4">: <?php echo e($bast->assetCodeRequest->asset_name); ?></span>
                            </div>
                        </div>
                        <div class="flex gap-3">
                            <span class="font-bold">-</span>
                            <div class="flex-1">
                                <span class="font-medium">Merk</span>
                                <span class="ml-4">: <?php echo e($bast->asset_merk ?? '-'); ?></span>
                            </div>
                        </div>
                        <div class="flex gap-3">
                            <span class="font-bold">-</span>
                            <div class="flex-1">
                                <span class="font-medium">Type</span>
                                <span class="ml-4">: <?php echo e($bast->asset_type ?? '-'); ?></span>
                            </div>
                        </div>
                        <div class="flex gap-3">
                            <span class="font-bold">-</span>
                            <div class="flex-1">
                                <span class="font-medium">Nomor Seri</span>
                                <span class="ml-4">: <?php echo e($bast->assetCodeRequest->serial_number ?? '-'); ?></span>
                            </div>
                        </div>
                        <div class="flex gap-3">
                            <span class="font-bold">-</span>
                            <div class="flex-1">
                                <span class="font-medium">RAM</span>
                                <span class="ml-4">: <?php echo e($bast->asset_ram ?? '-'); ?></span>
                            </div>
                        </div>
                        <div class="flex gap-3">
                            <span class="font-bold">-</span>
                            <div class="flex-1">
                                <span class="font-medium">Storage</span>
                                <span class="ml-4">: <?php echo e($bast->asset_storage ?? '-'); ?></span>
                            </div>
                        </div>
                        <div class="flex gap-3">
                            <span class="font-bold">-</span>
                            <div class="flex-1">
                                <span class="font-medium">Warna</span>
                                <span class="ml-4">: <?php echo e($bast->asset_color ?? '-'); ?></span>
                            </div>
                        </div>
                        <div class="flex gap-3">
                            <span class="font-bold">-</span>
                            <div class="flex-1">
                                <span class="font-medium">Peruntukan</span>
                                <span class="ml-4">: <?php echo e($bast->asset_purpose ?? '-'); ?></span>
                            </div>
                        </div>
                        <div class="flex gap-3">
                            <span class="font-bold">-</span>
                            <div class="flex-1">
                                <span class="font-medium">No.Coding</span>
                                <span class="ml-4 font-mono font-bold">: <?php echo e($bast->asset_coding ?? $bast->code_ga); ?></span>
                            </div>
                        </div>
                    </div>

                    
                    <div class="text-justify leading-relaxed text-slate-800 p-3 bg-slate-50 rounded border border-slate-200">
                        <p>Selanjutnya akan menjadi tanggung jawab ybs untuk menjaga, merawat barang inventaris kantor sebagaimana peruntukannya dan tidak terlepas dari tanggung jawab kerusakan dan kehilangan.</p>
                    </div>

                    
                    <div class="text-justify leading-relaxed text-slate-800">
                        <p>Demikian Berita Acara Serah Terima ini dibuat dan ditandatangani oleh kedua belah pihak.</p>
                    </div>

                    
                    <div class="mt-8 pt-6 border-t-2 border-slate-300">
                        <p class="text-sm font-medium mb-8">Jakarta, <?php echo e($bast->created_at->format('d F Y')); ?></p>

                        <div class="grid grid-cols-2 gap-8">
                            
                            <div class="text-center">
                                <p class="text-sm font-medium mb-12">Diserahkan Oleh,</p>
                                <?php if($bast->signed_by_it_at): ?>
                                    <p class="text-xs mb-1">✓ Ditandatangani</p>
                                    <p class="font-semibold"><?php echo e($bast->signed_by_it_name); ?></p>
                                    <p class="text-xs text-slate-600"><?php echo e($bast->signed_by_it_at->format('d/m/Y H:i')); ?></p>
                                <?php else: ?>
                                    <div style="height: 60px; border: 1px dashed #ccc; margin-bottom: 8px;"></div>
                                <?php endif; ?>
                                <p class="text-xs text-slate-600 mt-3">IT Department</p>
                            </div>

                            
                            <div class="text-center">
                                <p class="text-sm font-medium mb-12">Diterima Oleh,</p>
                                <?php if($bast->signed_by_recipient_at): ?>
                                    <p class="text-xs mb-1">✓ Ditandatangani</p>
                                    <p class="font-semibold"><?php echo e($bast->signed_by_recipient_name); ?></p>
                                    <p class="text-xs text-slate-600"><?php echo e($bast->signed_by_recipient_at->format('d/m/Y H:i')); ?></p>
                                <?php else: ?>
                                    <div style="height: 60px; border: 1px dashed #ccc; margin-bottom: 8px;"></div>
                                <?php endif; ?>
                                <p class="text-xs text-slate-600 mt-3">Divisi Penerima</p>
                            </div>
                        </div>
                    </div>
                </div>
             <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal53747ceb358d30c0105769f8471417f6)): ?>
<?php $attributes = $__attributesOriginal53747ceb358d30c0105769f8471417f6; ?>
<?php unset($__attributesOriginal53747ceb358d30c0105769f8471417f6); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal53747ceb358d30c0105769f8471417f6)): ?>
<?php $component = $__componentOriginal53747ceb358d30c0105769f8471417f6; ?>
<?php unset($__componentOriginal53747ceb358d30c0105769f8471417f6); ?>
<?php endif; ?>
        </div>

        
        <div class="space-y-4">
            
            <?php if (isset($component)) { $__componentOriginal53747ceb358d30c0105769f8471417f6 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal53747ceb358d30c0105769f8471417f6 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.card','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
                <h4 class="font-semibold text-slate-900 mb-4 text-sm">Status BAST</h4>
                <div class="space-y-3 text-sm">
                    <div class="flex items-center gap-2">
                        <div class="w-5 h-5 rounded-full bg-green-500 flex items-center justify-center text-white text-xs">✓</div>
                        <span>Draft Dibuat</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="w-5 h-5 rounded-full <?php echo e($bast->signed_by_it_at ? 'bg-green-500' : 'border-2 border-slate-300'); ?> flex items-center justify-center text-white text-xs">
                            <?php echo e($bast->signed_by_it_at ? '✓' : '1'); ?>

                        </div>
                        <span><?php echo e($bast->signed_by_it_at ? '✓ IT Signed' : 'IT Signing'); ?></span>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="w-5 h-5 rounded-full <?php echo e($bast->signed_by_recipient_at ? 'bg-green-500' : 'border-2 border-slate-300'); ?> flex items-center justify-center text-white text-xs">
                            <?php echo e($bast->signed_by_recipient_at ? '✓' : '2'); ?>

                        </div>
                        <span><?php echo e($bast->signed_by_recipient_at ? '✓ Recipient Signed' : 'Recipient Signing'); ?></span>
                    </div>
                </div>
             <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal53747ceb358d30c0105769f8471417f6)): ?>
<?php $attributes = $__attributesOriginal53747ceb358d30c0105769f8471417f6; ?>
<?php unset($__attributesOriginal53747ceb358d30c0105769f8471417f6); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal53747ceb358d30c0105769f8471417f6)): ?>
<?php $component = $__componentOriginal53747ceb358d30c0105769f8471417f6; ?>
<?php unset($__componentOriginal53747ceb358d30c0105769f8471417f6); ?>
<?php endif; ?>

            
            <?php if (isset($component)) { $__componentOriginal53747ceb358d30c0105769f8471417f6 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal53747ceb358d30c0105769f8471417f6 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.card','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
                <h4 class="font-semibold text-slate-900 mb-3 text-sm">Informasi</h4>
                <div class="text-xs space-y-2 text-slate-600">
                    <div>
                        <p class="font-semibold text-slate-900">Penerima</p>
                        <p><?php echo e($bast->recipient->name); ?></p>
                    </div>
                    <div>
                        <p class="font-semibold text-slate-900">Dibuat</p>
                        <p><?php echo e($bast->created_at->format('d/m/Y H:i')); ?></p>
                    </div>
                </div>
             <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal53747ceb358d30c0105769f8471417f6)): ?>
<?php $attributes = $__attributesOriginal53747ceb358d30c0105769f8471417f6; ?>
<?php unset($__attributesOriginal53747ceb358d30c0105769f8471417f6); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal53747ceb358d30c0105769f8471417f6)): ?>
<?php $component = $__componentOriginal53747ceb358d30c0105769f8471417f6; ?>
<?php unset($__componentOriginal53747ceb358d30c0105769f8471417f6); ?>
<?php endif; ?>
        </div>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal23a33f287873b564aaf305a1526eada4)): ?>
<?php $attributes = $__attributesOriginal23a33f287873b564aaf305a1526eada4; ?>
<?php unset($__attributesOriginal23a33f287873b564aaf305a1526eada4); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal23a33f287873b564aaf305a1526eada4)): ?>
<?php $component = $__componentOriginal23a33f287873b564aaf305a1526eada4; ?>
<?php unset($__componentOriginal23a33f287873b564aaf305a1526eada4); ?>
<?php endif; ?>
<?php /**PATH C:\Users\gener\Herd\IT-Ticketing\resources\views/bast/show.blade.php ENDPATH**/ ?>