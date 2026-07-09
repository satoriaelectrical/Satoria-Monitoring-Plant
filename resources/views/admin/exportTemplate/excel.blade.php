<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Data Export</title>
</head>
<body>
<table>
    <thead>
    <tr>
        @php
            $utilsData = \App\Http\Controllers\Utils::funToArray($data[0]->data);
        @endphp
        @foreach($utilsData as $header => $list)
            <th>{{$header}}</th>
        @endforeach
        <th>Created At</th>
    </tr>
    </thead>
    <tbody>
    @foreach($data as $list)
        @php
            $utilsData = \App\Http\Controllers\Utils::funToArray($list->data);
        @endphp
        @if($list->reset == '1' || $list->reset == 1)
            <tr style="background-color: red;">
        @else
            <tr>
                @endif
                @foreach($utilsData as $td)
                    @if(!is_object($td))
                        <td {{($list->reset == '1' || $list->reset == 1)? 'bgcolor="red"' : ''}} >{{$td}}</td>
                    @endif
                @endforeach
                <td {{($list->reset == '1' || $list->reset == 1)? 'bgcolor="red"' : ''}}>{{$list->created_at}}</td>
            </tr>
            @endforeach
    </tbody>
</table>
</body>
</html>
