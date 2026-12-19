@if ($errors->any())
    <div class="site-toast site-toast--error" role="alert">Проверьте данные формы.</div>
@elseif (session('success'))
    <div class="site-toast site-toast--success" role="status">
        <span class="toast-check" aria-hidden="true"></span>
        {{ session('success') }}
    </div>
@endif
