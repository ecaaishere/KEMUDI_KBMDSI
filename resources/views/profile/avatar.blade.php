@if($user->foto_url)
    <img src="{{ $user->foto_url }}" alt="Foto {{ $user->name }}"
         style="width:{{ $size }}px;height:{{ $size }}px;border-radius:50%;object-fit:cover">
@else
    <div style="width:{{ $size }}px;height:{{ $size }}px;border-radius:50%;background:#14532d;color:#fff;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:{{ round($size * 0.33) }}px">
        {{ $user->inisial }}
    </div>
@endif