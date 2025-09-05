<html>
    <title>Create books</title>
    <body>
        <h1>Add new book</h1><br>
        <a href='{{route('books.index')}}'>Back to books</a>
        <br>
        <form action = "{{route('books.store')}}" method="post">
@csrf

Title: <input type="text" id="title" name="title">
Author: <input type="text" id="author" name="author">
<button type="submit">Add Book</button>

        </form>
    </body>
</html>
