<!DOCTYPE html>
<html>
<head>

    <title>CRUD Ajax</title>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <meta name="csrf-token" content="{{ csrf_token() }}">

</head>
<body>


<div class="container mt-5">

    <h2 align="center"> CRUD Ajax </h2>
    <br><br>

    <input type="hidden" id="id">
    {{-- New record save hoga tou no id but jab edit hoga tou id bhi milega, isliye hidden field banayi hai --}}

    <input type="text" id="name" placeholder="Enter your name" class="form-control mb-2">
    <br>
    <input type="email" id="email" placeholder="Enter your email" class="form-control mb-2">
    <br>
    {{-- Donon ki input fields --}}

    <button type="button" id="save" class="btn btn-primary mb-3">Save</button>
    {{-- Button for save --}}

    <br><br>
    <h3 align="center">Table Data</h3>

    <table class="table table-bordered">

        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Edit</th>
            <th>Delete</th>
        </tr>

        @foreach($posts as $post)
        {{-- $posts -> controller se aaya hai, jisme humne Post::all() kiya hai, jisse hume database ke sare records mil jayenge, 
        aur unko hum $posts variable me store kar rahe hai, aur usko view me bhej rahe hai --}}

        <tr>
            <td>{{ $post->name }}</td>
            <td>{{ $post->email }}</td>

            <td>
                <button class="edit btn btn-warning"
                    data-id="{{ $post->id }}"
                    data-name="{{ $post->name }}"
                    data-email="{{ $post->email }}">
                    Edit
                </button>
            </td>

            <td>
                <button class="delete btn btn-danger" data-id="{{ $post->id }}">
                    Delete
                </button>
            </td>

        </tr>

        @endforeach

    </table>

</div>


<script>

$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});
// Ye code jQuery ko set karta hai ke har AJAX request ke headers mein Laravel ka CSRF (for form submission etc) token automatically include ho,
// jahan 'X-CSRF-TOKEN' key hoti hai aur us ki value HTML ke meta tag csrf-token se content attribute ke through uthayi jati hai,
// taake jab bhi AJAX request jaye to Laravel us token ko verify kar sake aur request ko security ki wajah se block na kare.



$(document).on('click', '.edit', function(){

    $('#id').val($(this).data('id'));
    $('#name').val($(this).data('name'));
    $('#email').val($(this).data('email'));

});



$('#save').click(function(){

    let id = $('#id').val();

    if(id == '')
    {
        $.post('/store', {
            name: $('#name').val(),
            email: $('#email').val()
        },
        function(){
            location.reload();
        });
    }
    else
    {
        $.post('/update/' + id, {
            name: $('#name').val(),
            email: $('#email').val()
        },
        function(){
            location.reload();
        });
    }

});


// DELETE
$(document).on('click', '.delete', function(){

    let id = $(this).data('id');

    $.get('/delete/' + id, function(){
        location.reload();
    });

});

</script>

</body>
</html>