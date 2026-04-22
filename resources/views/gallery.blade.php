<!DOCTYPE html>
<html>
<head>
    <title>Gallery</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background: linear-gradient(135deg,#141e30,#243b55);
            min-height:100vh;
            color:white;
        }

        .gallery-box{
            background:white;
            border-radius:20px;
            padding:30px;
            color:#333;
        }

        img{
            height:220px;
            object-fit:cover;
            border-radius:12px;
        }

        .title{
            font-weight:bold;
        }
    </style>
</head>

<body>

<div class="container py-5">

    <div class="text-center mb-4">
        <h1 class="title"> IMAGE GALLERY</h1>
        <a href="/upload" class="btn btn-info shadow mt-3">Upload Images</a>
    </div>

    <div class="gallery-box shadow">

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="row g-4">
            @foreach($photos as $photo)
            <div class="col-md-3 col-sm-6">
                <div class="card shadow-sm p-2">
                    <img src="{{ asset('images/'.$photo->image) }}" class="w-100">

                    <form action="{{ route('photos.destroy',$photo->id) }}" method="POST" class="mt-2">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger w-100">Delete</button>
                    </form>
                </div>
            </div>
            @endforeach
        </div>

        <div class="mt-4 text-center">
            {{ $photos->links() }}
        </div>

    </div>

</div>

</body>
</html>