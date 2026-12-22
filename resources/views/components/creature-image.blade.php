@props(['src' => null, 'name' => ''])
{{--
    Props:
    src: URL da imagem da criatura (ex.: /images/creatures/346.png); sem src, não mostra nada
    name: nome da criatura, usado como texto alternativo

    Imagem da criatura (sprite virado para o sul), encaixada na caixa do pai com a proporção preservada.
    O pai precisa ter position: relative.

    <x-creature-image src="/images/creatures/346.png" name="Terramite" />
--}}
@if ($src)
    <img {{ $attributes->class(['absolute inset-0 h-full w-full object-contain p-1']) }} src="{{ $src }}" alt="{{ $name }}" loading="lazy" draggable="false">
@endif
