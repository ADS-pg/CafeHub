<div class="my-6 overflow-x-auto">
    <table class="min-w-full border border-collapse border-gray-300 divide-y divide-gray-900">
        {{-- Проверка, есть ли у таблицы заголовки --}}
        @if($data->withHeadings)
            <thead class="bg-gray-700">
                <tr>
                    {{-- Первая строка данных - заголовки --}}
                    @foreach(array_shift($data->content) as $heading)
                        <th scope="col" class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-900 uppercase">
                            {!! $heading !!}
                        </th>
                    @endforeach
                </tr>
            </thead>
        @endif

        <tbody class="bg-white divide-y divide-gray-300">
            {{-- Перебор оставшихся строк с данными --}}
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
