@extends( "layouts.app")

@section( "title",'Plant Monitoring Satoria | getLineTable')

@section( "container")
    <table id="listLineDevice" class="table table-striped" style="width: 100%">
        <thead>
        <tr>
            <th>No</th>
            <th>line</th>
            <th>device</th>
            <th>tableName</th>
            <th></th>
        </tr>
        </thead>
        <tbody>
        @foreach($data as $index => $tdata)
            <tr><td>{{$index}}</td>
                <td>{{$tdata->line}}</td>
                <td>{{$tdata->device}}</td>
                <td>{{$tdata->tableName}}</td>
                <td><div class="btn-group">
                        <a class="btn-outline-info btn" href="{{route("getMchAPIJSONImgLineII",["device"=>$tdata->device])}}" >Link IMG JSON</a>
                        <a class="btn-outline-info btn" href="{{route("getMchAPIJSONStcLineII",["device"=>$tdata->device])}}" >Link Statistic JSON</a>
                    </div></td>
            </tr>
        @endforeach
        </tbody>
        <tfoot>
        <tr>
            <th>No</th>
            <th>line</th>
            <th>device</th>
            <th>tableName</th>
            <th></th>
        </tr>
        </tfoot>
    </table>

    <script type="text/javascript">
        $(document).ready(function () {
            $("#listLineDevice").DataTable()
        })
    </script>
@endsection
