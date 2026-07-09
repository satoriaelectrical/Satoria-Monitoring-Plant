
<!-- ERROR Toast Container -->
<div aria-live="polite" aria-atomic="true" class="position-fixed bottom-0 end-0 p-3">
    <div class="toast-container">
        <div id="errorToast" class="toast align-items-center bg-danger border-0" role="alert"
             aria-live="assertive" aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body" id="errorToastMessage">
                    Error message goes here.
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"
                        aria-label="Close"></button>
            </div>
        </div>
    </div>
</div>
<!-- ERROR End of Toast Container -->

<!-- SUCCESS Toast Container -->
<div aria-live="polite" aria-atomic="true" class="position-fixed bottom-0 end-0 p-3">
    <div class="toast-container">
        <div id="successToast" class="toast align-items-center bg-success border-0" role="alert"
             aria-live="assertive" aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body" id="successToastMessage">
                    Success message goes here.
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"
                        aria-label="Close"></button>
            </div>
        </div>
    </div>
</div>
<!--SUCCESS End of Toast Container -->

<script type="text/javascript">
    @if (session('success_message'))
    showSuccessToast(@json(session('success_message')));
    @endif

    function showSuccessToast(message) {
        $('#successToastMessage').html(message);
        var toast = new bootstrap.Toast($('#successToast'));
        toast.show();
    }

    @if ($errors->any())
    showErrorToast(@json($errors->all()));
    @endif

    function showErrorToast(messages) {
        if (Array.isArray(messages)) {
            messages = messages.join('<br>');
        }
        $('#errorToastMessage').html(messages);
        var toast = new bootstrap.Toast($('#errorToast'));
        toast.show();
    }
</script>
