<div style="margin-bottom: 12px;">
    <label for="{{ $name }}" style="display:block; font-weight:bold;">
        {{ $label }}
    </label>

    <input
        id="{{ $name }}"
        name="{{ $name }}"
        type="{{ $type }}"
        value="{{ old($name, $value) }}"
        placeholder="{{ $placeholder }}"
        style="padding:8px; width:250px; border:1px solid #ccc;"
    >

    @error($name)
        <div style="color:red; font-size:12px;">
            {{ $message }}
        </div>
    @enderror
</div>
