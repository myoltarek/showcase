<div class="form-group {{ $groupClass ?? '' }} mb-3">
    <label for="{{ $name }}" class="{{ $required ?? '' }}">{{ $labelName }}</label>
    <select name="{{ $name }}" id="{{ $name }}" class="form-select form-select-sm {{ $class ?? '' }}" @if(!empty($onchange)) onchange="{{ $onchange }}" @endif>
        {{ $slot }}
    </select>
    @isset($error)
        @error($error)
            <small class="text-danger d-block">{{ $message }}</small>
        @enderror
    @endisset
</div>
