@props(['url'])
<tr>
<td class="header">
<a href="{{ $url }}" style="display: inline-block;">
{{-- Elvarg Logo Text (Replace with <img> tag when you have a logo) --}}
{{--<span style="color: #ffffff; font-size: 28px; font-weight: 700; font-family: 'Cinzel', serif; text-decoration: none; letter-spacing: 2px;">
    {{ config('app.name') }}
</span>--}}
{{-- To use an image logo, replace the span above with: --}}
<img src="{{ asset('https://elvarg.io/images/hero.png') }}" class="logo" alt="{{ config('app.name') }}" style="max-height: 200px; width: auto;">
</a>
</td>
</tr>
