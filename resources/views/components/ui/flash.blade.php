@if (session('toast'))
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const toast = @json(session('toast'));
            window.toast?.show(toast.message, toast.type || 'success');
        });
    </script>
@endif

@isset($errors)
    @if ($errors->any())
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const errors = @json($errors->all());
                errors.slice(0, 3).forEach((message) => window.toast?.show(message, 'error', 6000));
            });
        </script>
    @endif
@endisset
