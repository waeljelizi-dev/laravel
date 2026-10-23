{{-- resources/views/partials/flash-messages.blade.php --}}

@php
    $messages = [
        'success' => ['bg' => 'bg-green-50', 'border' => 'border-green-200',
                      'text' => 'text-green-800', 'icon' => 'ti-circle-check',
                      'icon_color' => 'text-green-500'],
        'error'   => ['bg' => 'bg-red-50',   'border' => 'border-red-200',
                      'text' => 'text-red-800',   'icon' => 'ti-circle-x',
                      'icon_color' => 'text-red-500'],
        'warning' => ['bg' => 'bg-yellow-50','border' => 'border-yellow-200',
                      'text' => 'text-yellow-800','icon' => 'ti-alert-triangle',
                      'icon_color' => 'text-yellow-500'],
        'info'    => ['bg' => 'bg-blue-50',  'border' => 'border-blue-200',
                      'text' => 'text-blue-800',  'icon' => 'ti-info-circle',
                      'icon_color' => 'text-blue-500'],
    ];
@endphp

@foreach($messages as $type => $style)
    @if(session()->has($type))
        <div
            x-data="{ show: true }"
            x-show="show"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 -translate-y-2"
            x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 translate-y-0"
            x-transition:leave-end="opacity-0 -translate-y-2"
            x-init="@if($type !== 'error') setTimeout(() => show = false, 5000) @endif"
            class="flex items-start gap-3 border rounded-xl px-4 py-3 mb-3
                   {{ $style['bg'] }} {{ $style['border'] }} {{ $style['text'] }}"
            role="alert"
            aria-live="polite"
        >
            <i class="ti {{ $style['icon'] }} {{ $style['icon_color'] }}
                      text-xl flex-shrink-0 mt-0.5"
               aria-hidden="true"></i>

            <p class="flex-1 text-sm font-medium">
                {{ session($type) }}
            </p>

            <button
                @click="show = false"
                class="flex-shrink-0 opacity-50 hover:opacity-100
                       transition-opacity ml-2"
                aria-label="Dismiss"
            >
                <i class="ti ti-x text-sm" aria-hidden="true"></i>
            </button>
        </div>
    @endif
@endforeach

{{-- Validation errors — grouped ─────────────────────────────── --}}
@if($errors->any() && $errors->getBag('default')->any())
    <div
        x-data="{ show: true }"
        x-show="show"
        class="flex items-start gap-3 border rounded-xl px-4 py-3 mb-3
               bg-red-50 border-red-200 text-red-800"
        role="alert"
        aria-live="polite"
    >
        <i class="ti ti-circle-x text-red-500 text-xl flex-shrink-0 mt-0.5"
           aria-hidden="true"></i>

        <div class="flex-1">
            <p class="text-sm font-semibold mb-1">
                Please fix the following:
            </p>
            <ul class="list-disc list-inside space-y-0.5">
                @foreach($errors->all() as $error)
                    <li class="text-sm">{{ $error }}</li>
                @endforeach
            </ul>
        </div>

        <button
            @click="show = false"
            class="flex-shrink-0 opacity-50 hover:opacity-100
                   transition-opacity ml-2"
            aria-label="Dismiss"
        >
            <i class="ti ti-x text-sm" aria-hidden="true"></i>
        </button>
    </div>
@endif