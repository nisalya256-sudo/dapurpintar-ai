<div class="alert alert-{{ $type ?? 'primary' }}" role="alert">
    <h4 class="alert-heading">{{ $title }}</h4>
    <div>
        {{ $slot }}
    </div>
</div>
</div>