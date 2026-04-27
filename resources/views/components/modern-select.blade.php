@props(['name', 'options', 'selected' => '', 'placeholder' => 'Sélectionner...', 'id' => null, 'className' => ''])

@php
    $id = $id ?? 'modern_select_' . str_replace(['[', ']'], ['_', ''], $name) . '_' . uniqid();
    $optionsForJs = is_string($options) ? (json_decode($options, true) ?? []) : $options;
    if ($optionsForJs instanceof \Illuminate\Support\Collection) {
        $optionsForJs = $optionsForJs->values()->all();
    }
@endphp

<div class="custom-select-container {{ $className }}"
     x-data="modernSelect(@js([
         'selected' => $selected,
         'options' => $optionsForJs,
         'placeholder' => $placeholder,
         'inputId' => $id,
     ]))"
     @click.outside="open = false"
     :style="open ? 'z-index: 10001' : 'z-index: 1'">

    <input type="hidden" name="{{ $name }}" :value="value" id="{{ $id }}" class="modern-select">

    <button type="button" class="custom-select-trigger" @click="open = !open">
        <span x-text="selectedLabel" class="text-truncate me-2"></span>
        <i class="bi bi-chevron-down opacity-50 ms-auto"></i>
    </button>

    <div class="glass-dropdown" x-show="open"
         x-transition:enter="transition ease-out duration-100"
         x-transition:enter-start="opacity-0 transform scale-95"
         x-transition:enter-end="opacity-100 transform scale-100"
         style="display: none;">

        @if($placeholder)
        <div class="dropdown-item-custom" :class="!value ? 'selected' : ''" @click="select('')">
            {{ $placeholder }}
            <i class="bi bi-check2" x-show="!value"></i>
        </div>
        @endif

        <template x-for="opt in options" :key="opt.id">
            <div class="dropdown-item-custom" :class="String(opt.id) === String(value) ? 'selected' : ''" @click="select(opt.id)">
                <span x-text="opt.label || opt.nom || opt.code || opt.nom_salle || opt.prenom"></span>
                <i class="bi bi-check2" x-show="String(opt.id) === String(value)"></i>
            </div>
        </template>
    </div>
</div>
