<!DOCTYPE html>
<html>
<head>
    <title>Image Upload</title>
</head>
<body>

<h1>Image Upload</h1>
<form action="{{ route('photos.store.single') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <input type="file" name="image" required>
    <button type="submit">Upload</button>
</form>

<h1>Multiple Upload</h1>
<form action="{{ route('photos.store.multiple') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <input type="file" name="images[]" multiple required>
    <button type="submit">Upload</button>
</form>

@if(session('success'))
    <p>{{ session('success') }}</p>
@endif


<h1>Uploaded Photos</h1>

@foreach($photos as $photo)
    <div>
        <img src="{{ asset('images/'.$photo->image) }}" width="200">

        <form action="{{ route('photos.destroy', $photo->id) }}" method="POST">
            @csrf
            @method('DELETE')
            <button>Delete</button>
        </form>
    </div>
@endforeach



{{ $photos->links() }}

</body>
</html>