<style type="text/css">
table td,
table th {
    border: 1px solid black;
}
</style>
<div class="container">


    <br />
    <a href="{{ route('pdfview',['download'=>'pdf']) }}">Download PDF</a>
    <table>
        <tr>
            <th>No</th>
            <th>Title</th>
            <th>Description</th>
            <th>Description</th>
            <th>Description</th>
            <th>Description</th>
            <th>Description</th>
            <th>Description</th>
            <th>Description</th>
             <th>Description</th>
               <th>Description</th>
        </tr>
        @foreach ($items as $key => $item)
        <tr>
            <td>{{ ++$key }}</td>
            <td>{{ $item->name }}</td>
            <td>{{ $item->type }}</td>
            <td>{{ ++$key }}</td>
            <td>{{ $item->name }}</td>
            <td>{{ $item->type }}</td>
            <td>{{ ++$key }}</td>
            <td>{{ $item->name }}</td>
            <td>{{ $item->type }}</td>
              <td>{{ $item->type }}</td>
               <td>{{ $item->type }}</td>
        </tr>
        @endforeach
    </table>
</div>