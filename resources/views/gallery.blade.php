<!DOCTYPE html>
<html>
<head>
    <title>Gallery </title>
</head>
<body>

<h1>LOPEZ RUSTY IMAGE UPLOAD</h1>
<a href="/upload">Upload More</a>

@if(session('success'))
<p style="color:green">{{ session('success') }}</p>
@endif

<br><br>

@foreach($photos as $photo)
    <div style="margin-bottom:20px">
        <img src="{{ asset('images/'.$photo->image) }}" width="200"><br>

        <form action="{{ route('photos.destroy', $photo->id) }}" method="POST">
            @csrf
            @method('DELETE')
            <button type="submit">Delete</button>
        </form>
    </div>
@endforeach

{{ $photos->links() }}

</body>
</html>