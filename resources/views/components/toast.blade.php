<div id="toast-container" class="fixed bottom-5 right-5 z-50 flex flex-col gap-2"></div>
<script>
function showToast(message, type) {
    type = type || 'error';
    var container = document.getElementById('toast-container');
    var toast = document.createElement('div');
    var colors = { error: 'bg-red-500', success: 'bg-green-500', warning: 'bg-yellow-500', info: 'bg-blue-500' };
    var iconSvg = {
        error: '<svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="1.5"/><path d="M12 8V13" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/><circle cx="12" cy="16.5" r="1" fill="currentColor"/></svg>',
        success: '<svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="1.5"/><path d="M8 12.5L10.5 15L16 9.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>',
        warning: '<svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none"><path d="M12 3L2.5 20.5H21.5L12 3Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M12 10V14" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/><circle cx="12" cy="17" r="1" fill="currentColor"/></svg>',
        info: '<svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="1.5"/><path d="M12 11V17" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/><circle cx="12" cy="8" r="1" fill="currentColor"/></svg>'
    };
    var closeSvg = '<svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none"><path d="M16 8L8 16M8 8L16 16" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>';
    toast.className = (colors[type] || colors.error) + ' text-white px-4 py-3 rounded-lg shadow-lg flex items-center gap-3 min-w-[280px] max-w-md animate-slide-in';
    toast.innerHTML = (iconSvg[type] || iconSvg.error) + '<span class="flex-1 text-sm">' + message + '</span><button onclick="this.parentElement.remove()" class="text-white/80 hover:text-white">' + closeSvg + '</button>';
    container.appendChild(toast);
    setTimeout(function() {
        toast.style.opacity = '0';
        setTimeout(function() { toast.remove(); }, 300);
    }, 5000);
}
function showValidationErrors(errors) {
    if (typeof errors === 'object') {
        Object.values(errors).forEach(function(error) {
            var message = Array.isArray(error) ? error[0] : error;
            showToast(message);
        });
    } else if (typeof errors === 'string') {
        showToast(errors);
    }
}
</script>