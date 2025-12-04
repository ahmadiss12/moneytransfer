@props(['type' => 'success', 'message' => '', 'id' => null])

@php
    $alertId = $id ?? 'alert-' . uniqid();
    $typeClasses = [
        'success' => 'transfer-alert-success',
        'error' => 'transfer-alert-error',
        'warning' => 'transfer-alert-warning',
    ];
    $alertClass = $typeClasses[$type] ?? $typeClasses['success'];
@endphp

<div id="{{ $alertId }}" class="transfer-alert {{ $alertClass }}" style="display:none;">
    {{ $message }}
</div>

<script>
    (function() {
        const alertEl = document.getElementById('{{ $alertId }}');
        if (alertEl) {
            // Show alert with animation
            alertEl.style.display = 'block';
            alertEl.style.opacity = '0';
            alertEl.style.transform = 'translateY(-10px)';
            
            // Animate in
            setTimeout(() => {
                alertEl.style.transition = 'all 0.3s ease';
                alertEl.style.opacity = '1';
                alertEl.style.transform = 'translateY(0)';
            }, 10);
            
            // Auto-hide after delay (if type is success)
            @if($type === 'success')
            setTimeout(() => {
                alertEl.style.opacity = '0';
                alertEl.style.transform = 'translateY(-10px)';
                setTimeout(() => {
                    alertEl.style.display = 'none';
                }, 300);
            }, 3000);
            @endif
        }
    })();
</script>

