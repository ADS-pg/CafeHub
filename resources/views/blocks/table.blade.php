<div class="my-6 overflow-x-auto">
    <table class="min-w-full border border-collapse border-gray-200 divide-y divide-gray-200">
        {{-- Проверяем, есть ли у таблицы заголовки --}}
        @if($data->withHeadings)
            <thead class="bg-gray-50">
                <tr>
                    {{-- Первая строка данных - это заголовки --}}
                    @foreach(array_shift($data->content) as $heading)
                        <th scope="col" class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">
                            {!! $heading !!}
                        </th>
                    @endforeach
                </tr>
            </thead>
        @endif

        <tbody class="bg-white divide-y divide-gray-200">
            {{-- Перебираем оставшиеся строки с данными --}}
            @foreach($data->content as $row)
                <tr>
                    @foreach($row as $cell)
                        <td class="px-6 py-4 text-sm text-gray-900 whitespace-nowrap">
                            {!! $cell !!}
                        </td>
                    @endforeach
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
