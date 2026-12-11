@if (session('success')) <div class="alert success">{{ session('success') }}</div> @endif
@if (session('error')) <div class="alert error">{{ session('error') }}</div> @endif
@if ($errors->any() && ! request()->routeIs('login'))
    <div class="alert error">Corrija os campos destacados abaixo.</div>
@endif
