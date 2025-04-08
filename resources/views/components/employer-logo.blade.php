@props(['employer' ,'width' => 90])

<img src="{{ asset($employer->logo) }}" alt="Logo Company" class="rounded-xl" width="{{ $width }}">
