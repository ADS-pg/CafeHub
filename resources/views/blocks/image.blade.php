<figure class="my-6">
    <img src="{{ $data->file['url'] }}" alt="{{ $data->caption ?? '' }}" class="w-full rounded-lg shadow-md">
    @if(!empty($data->caption))
        <figcaption class="mt-2 text-sm italic text-center text-gray-500">{{ $data->caption }}</figcaption>
    @endif
</figure>