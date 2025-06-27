@if($data->style === 'ordered')
    <ol class="my-4 space-y-2 list-decimal list-inside">
        @foreach($data->items as $item)
            <li>{!! $item !!}</li>
        @endforeach
    </ol>
@else
    <ul class="my-4 space-y-2 list-disc list-inside">
        @foreach($data->items as $item)
            <li>{!! $item !!}</li>
        @endforeach
    </ul>
@endif