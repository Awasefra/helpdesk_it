@if (session()->has('error'))
    <script type="module">
        document.addEventListener('DOMContentLoaded', function() {
            const message = "{{ session('error') }}";
            setToaster({
                type: "error",
                message
            });
        })
    </script>
@endif

@if (session()->has('success'))
    <script type="module">
        document.addEventListener('DOMContentLoaded', function() {
            const message = "{{ session('success') }}";
            setToaster({
                type: "success",
                message
            });
        })
    </script>
@endif
