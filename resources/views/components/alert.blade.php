@props([
    'type' => 'info',
])
<div style="padding:15px; border:1px solid #ccc; background:#f5f5f5;">
    <strong>{{ ucfirst($type) }}:</strong>
    {{ $slot }}
</div>
