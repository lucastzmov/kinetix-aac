@props([])
{{--
    Aviso de que este é um servidor de testes, só para estudo. Abre sozinho na primeira visita
    (a pessoa precisa clicar em "Entendi") e não volta a abrir naquele navegador. Para mostrar de novo
    a todo mundo, troque a chave em data-modal-once.

    Já está no layout público: não inclua em views. Para reabrir à mão:
    <x-button type="button" data-modal-open="#aviso-servidor-teste">Ver aviso</x-button>

    <x-notice.test-server />
--}}
@php $name = config('ot.name'); @endphp
<x-modal id="aviso-servidor-teste" title="Servidor de testes" icon="flask-conical" tone="warning" :dismissible="false" data-modal-once="servidor-teste-v1">
    <p class="font-bold">{{ $name }} é um servidor de teste, feito só para estudo.</p>
    <p class="mt-2">Antes de continuar, saiba que:</p>
    <ul class="mt-2 list-disc space-y-1.5 pl-5 text-sm">
        <li>O servidor e este site podem ser <strong>desligados ou excluídos a qualquer momento</strong>, sem aviso.</li>
        <li>Contas, personagens, itens e progresso podem ser <strong>apagados ou resetados</strong> quando quisermos. Não há backup nem compensação.</li>
        <li>Pode haver erros, instabilidade e mudanças a todo momento.</li>
        <li><strong>Nada aqui é vendido de verdade.</strong> Não faça pagamentos nem informe dados de cartão.</li>
        <li>Não use aqui uma senha que você usa em outros sites.</li>
        <li>Projeto independente, sem ligação com a CipSoft. Tibia é marca registrada da CipSoft GmbH.</li>
    </ul>
    <x-slot:footer>
        <x-button type="button" icon="check" data-modal-close>Entendi</x-button>
    </x-slot:footer>
</x-modal>
