<!DOCTYPE html>
<html>
<head>
    <title>Image Upload</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background: linear-gradient(135deg,#0f2027,#203a43,#2c5364);
            min-height:100vh;
            color:white;
        }

        .left-panel{
            background:#102733;
            border-radius:20px;
            padding:30px;
        }

        .right-panel{
            background:#ffffff;
            border-radius:20px;
            padding:25px;
            color:#333;
        }

        .card{
            border:none;
            border-radius:15px;
        }

        img{
            height:150px;
            object-fit:cover;
            border-radius:10px;
        }
    </style>
</head>

<body>

<div class="container-fluid py-5">

<div class="row g-4">

    <!-- LEFT SIDE = UPLOAD -->
    <div class="col-md-4">
        <div class="left-panel shadow">

            <h2 class="mb-4 text-center">📤 Upload Images</h2>

            <!-- Single Upload -->
            <div class="card p-3 mb-4">
                <form action="{{ route('photos.store.single') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <label class="fw-bold">Single Image</label>
                    <input type="file" name="image" class="form-control my-2" required>
                    <button class="btn btn-primary w-100">Upload</button>
                </form>
            </div>

            <!-- Multiple Upload -->
            <div class="card p-3">
                <form action="{{ route('photos.store.multiple') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <label class="fw-bold">Multiple Images</label>
                    <input type="file" name="images[]" multiple class="form-control my-2" required>
                    <button class="btn btn-dark w-100">Upload Multiple</button>
                </form>
            </div>

            @if(session('success'))
                <div class="alert alert-success mt-3">
                    {{ session('success') }}
                </div>
            @endif

        </div>
    </div>

    <!-- RIGHT SIDE = MINI GALLERY -->
    <div class="col-md-8">
        <div class="right-panel shadow">

            <h2 class="mb-4 text-center">Latest Uploads</h2>

            <div class="row g-3">
                @foreach($photos as $photo)
                <div class="col-md-4">
                    <div class="card p-2 shadow-sm">
                        <img src="{{ asset('images/'.$photo->image) }}" class="w-100">

                        <form action="{{ route('photos.destroy',$photo->id) }}" method="POST" class="mt-2">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger w-100 btn-sm">Delete</button>
                        </form>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="mt-3">
                {{ $photos->links() }}
            </div>

        </div>
    </div>

</div>
</div>

</body>
</html>