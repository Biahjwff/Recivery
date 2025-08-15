@vite('resources/js/showToast.js')

@php
    switch ($type) {
        case 'success':
            $classesToast = 'toast d-flex align-items-center bg-success-subtle border border-success';
            $classText = 'text-success';
            $icon = '<img src="' . asset("imgs/correto.png") . '" alt="" width="30">';
            break;

        case 'warning':
            $classesToast = 'toast d-flex align-items-center bg-warning-subtle border border-warning';
            $classText = 'text-warning';
            $icon = '<img src="' . asset("imgs/aviso.png") . '" alt="" width="30">';
            break;

        case 'danger':
            $classesToast = 'toast d-flex align-items-center bg-danger-subtle border border-danger';
            $classText = 'text-danger';
            $icon = '<img src="' . asset("imgs/cruz.png") . '" alt="" width="30">';
            break;
    }
@endphp

<div class="toast-container position-fixed top-0 end-0 p-3">
    <div 
        id="liveToast" 
        role="alert" 
        aria-live="assertive" 
        aria-atomic="true"
        {{ $attributes->merge(['class' => $classesToast]) }} 
    >
        <div class="d-flex">
            <div class="toast-body {{ $classText }}">
                <div class="d-inline-flex align-items-center gap-1">
                    <span>
                        {!! $icon !!}
                    </span>
                    {{ $message }}
                </div>
            </div>
        </div>
    </div>
</div>