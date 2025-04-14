@use('Filament\Support\Facades\FilamentAsset')

<x-dynamic-component :component="$getFieldWrapperView()" :field="$field">
    @if($isDisabled())
        <iframe class="w-full" srcdoc="{{ $getRecord()->body }}" onload="resizeIframe(this)"></iframe>

        <script>
            function resizeIframe(iframe) {
                iframe.style.height = iframe.contentWindow.document.body.scrollHeight + "px";
            }
        </script>
    @else
        <div
            x-load
            x-load-src="{{ FilamentAsset::getAlpineComponentSrc('filament-database-mail', 'martinpetricko/filament-database-mail') }}"
            x-ignore
            x-data="initUnlayer({
                id: '{{ $getId() }}',
                projectId: '{{ $getProjectId() }}',
                locale: '{{ $getLocale() }}',
                state: $wire.entangle('{{ $getStatePath() }}'),
                metaState: $wire.entangle('{{ $getMetaStatePath() }}'),
                mergeTags: $wire.entangle('{{ $getMergeTagsStatePath() }}'),
            })"
        >
            <div wire:ignore x-ref="unlayer" id="{{$getId()}}" style="height: 700px;"></div>
        </div>
    @endif
</x-dynamic-component>
