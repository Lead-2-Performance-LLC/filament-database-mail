<x-dynamic-component :component="$getEntryWrapperView()" :entry="$entry">
    <div class="bg-gray-100 rounded-lg dark:text-gray-200 dark:bg-gray-800 dark:border dark:border-gray-600 overflow-x-auto">
        <pre>
            <code>
@foreach($getState() ?: [] as $line => $content)
@if($getRecord()->line - 1 === $line)
<span class="bg-gray-200 dark:text-gray-300 dark:bg-gray-900">{{ $content }}</span>
@else
{{ $content }}
@endif
@endforeach
            </code>
        </pre>
    </div>
</x-dynamic-component>
