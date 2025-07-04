<h{{ $data->level }} @class([
    'font-bold',
    'mt-4 mb-16',
    'leading-tight',
    'text-4xl' => $data->level == 1,
    'text-3xl' => $data->level == 2,
    'text-2xl' => $data->level >= 3,
])>
    {!! $data->text !!}
</h{{ $data->level }}>