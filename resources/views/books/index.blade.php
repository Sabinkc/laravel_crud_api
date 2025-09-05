<html>
    <head>
        <title>Books Collection</title>
        <body>
            <h1>My Book Collection</h1>

            @if(session('success'))
<p>{{session('success')}}</p><br>
 @endif
<a href = {{route('books.create')}}>Add new book</a>
<br>
<table>
    <thead>
        <tr>
            <th>
                    <th>ID</th>
                <th>Title</th>
                <th>Author</th>
                <th>Actions</th>
            </th>
        </tr>
    </thead>
    <tbody>
        @foreach ($books as $book )
<tr>
    <td>{{$book->id}}</td>
    <td>{{ $book->title }}</td>
                <td>{{ $book->author }}</td>
              <td>
                <form action="{{route('books.destroy',$book->id)}}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Delete</button>
                </form>
              </td>
</tr>
        @endforeach
    </tbody>
</table>
@if ($books->isEmpty())
<p>No books available</p>
@endif



        </body>
    </head>
</html>
