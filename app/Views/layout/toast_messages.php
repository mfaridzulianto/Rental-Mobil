<!-- Toast Container -->
<div aria-live="polite" aria-atomic="true" class="position-relative">
    <div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index: 1060;">
        
        <?php 
        $finalSuccessMsg = getFlashMessage('success') ?: ($success ?? null);
        if ($finalSuccessMsg): 
        ?>
            <div class="toast align-items-center text-bg-success border-0" role="alert" aria-live="assertive" aria-atomic="true" data-bs-delay="4000">
                <div class="d-flex">
                    <div class="toast-body">
                        <i class="bi bi-check-circle me-2"></i><?php echo htmlspecialchars($finalSuccessMsg); ?>
                    </div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
            </div>
        <?php endif; ?>

        <?php 
        $rawError = getFlashMessage('error') ?: ($error ?? ($errors ?? null));
        $finalErrorMsg = '';
        if ($rawError) {
            $finalErrorMsg = is_array($rawError) ? implode('<br>', array_map('htmlspecialchars', $rawError)) : htmlspecialchars($rawError);
        }
        if ($finalErrorMsg): 
        ?>
            <div class="toast align-items-center text-bg-danger border-0" role="alert" aria-live="assertive" aria-atomic="true" data-bs-delay="5000">
                <div class="d-flex">
                    <div class="toast-body">
                        <i class="bi bi-exclamation-circle me-2"></i><?php echo $finalErrorMsg; ?>
                    </div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
            </div>
        <?php endif; ?>

        <?php 
        $finalWarningMsg = getFlashMessage('warning') ?: ($warning ?? null);
        if ($finalWarningMsg): 
        ?>
            <div class="toast align-items-center text-bg-warning border-0" role="alert" aria-live="assertive" aria-atomic="true" data-bs-delay="5000">
                <div class="d-flex">
                    <div class="toast-body">
                        <i class="bi bi-exclamation-triangle me-2"></i><?php echo htmlspecialchars($finalWarningMsg); ?>
                    </div>
                    <button type="button" class="btn-close me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
            </div>
        <?php endif; ?>
        
    </div>
</div>

<!-- Toast Initialization Script -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var toastElList = [].slice.call(document.querySelectorAll('.toast'))
        var toastList = toastElList.map(function(toastEl) {
            var toast = new bootstrap.Toast(toastEl);
            toast.show();
            return toast;
        });
    });
</script>
