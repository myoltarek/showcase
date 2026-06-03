<div class="form-group row {{ $rowClass ?? '' }}">
    <label for="{{ $name }}" class="{{ $labelClass ?? 'col-sm-2' }} {{ $required ?? '' }}">{{ $labelName }}</label>
    <div class="col-sm-10 {{ $col ?? '' }}">
        @if(!empty($optionalTop))<p class="mb-0 optional-text">{{ $optionalTop }}</p>@endif
        <textarea class="form-control form-control-sm {{ $class ?? '' }}" name="{{ $name }}" rows="{{ $rows ?? 4 }}" id="{{ $name }}" placeholder="{{ $placeholder ?? '' }}">{{ $value ?? '' }}</textarea>
        @if(!empty($optionalBottom))<p class="mb-0 optional-text">{{ $optionalBottom }}</p>@endif
        @isset($error)
            @error($error)
                <small class="text-danger">{{ $message }}</small>
            @enderror
        @endisset
    </div>
</div>
