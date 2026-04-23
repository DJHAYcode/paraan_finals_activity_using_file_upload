<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modern Gallery</title>

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Arial,sans-serif;
        }

        body{
            background:#f5f5f5;
            padding:40px;
        }

        .container{
            max-width:1200px;
            margin:auto;
        }

        .title{
            text-align:center;
            margin-bottom:40px;
        }

        .title h1{
            font-size:48px;
            margin-bottom:10px;
        }

        .title p{
            color:gray;
        }

        .grid{
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(300px,1fr));
            gap:20px;
            margin-bottom:40px;
        }

        .card{
            background:white;
            padding:25px;
            border-radius:20px;
            box-shadow:0 5px 20px rgba(0,0,0,0.1);
        }

        .card h2{
            margin-bottom:20px;
        }

        input[type=file]{
            width:100%;
            padding:12px;
            border:1px solid #ddd;
            border-radius:10px;
            margin-bottom:20px;
        }

        button{
            width:100%;
            padding:12px;
            border:none;
            background:black;
            color:white;
            border-radius:10px;
            cursor:pointer;
            transition:0.3s;
        }

        button:hover{
            background:#333;
        }

        .gallery{
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
            gap:20px;
        }

        .photo{
            background:white;
            border-radius:20px;
            overflow:hidden;
            box-shadow:0 5px 20px rgba(0,0,0,0.1);
        }

        .photo img{
            width:100%;
            height:250px;
            object-fit:cover;
        }

        .photo-content{
            padding:15px;
        }

        .photo-content p{
            margin-bottom:15px;
            color:gray;
        }

        .delete{
            background:#e53935;
        }

        .delete:hover{
            background:#c62828;
        }

        .success{
            background:#d4edda;
            color:#155724;
            padding:15px;
            border-radius:10px;
            margin-bottom:20px;
        }

        .errors{
            background:#f8d7da;
            color:#721c24;
            padding:15px;
            border-radius:10px;
            margin-bottom:20px;
        }
    </style>
</head>
<body>

<div class="container">

    <div class="title">
        <h1>Photo Gallery</h1>
        <p>Upload and manage your photos.</p>
    </div>

    @if(session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="errors">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid">

        <div class="card">
            <h2>Single Upload</h2>

            <form action="{{ route('photos.store.single') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <input type="file" name="image" required>

                <button type="submit">
                    Upload Image
                </button>
            </form>
        </div>

        <div class="card">
            <h2>Multiple Upload</h2>

            <form action="{{ route('photos.store.multiple') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <input type="file" name="images[]" multiple required>

                <button type="submit">
                    Upload Images
                </button>
            </form>
        </div>

    </div>

    <div class="gallery">

        @foreach($photos as $photo)

            <div class="photo">

                <img src="{{ asset('images/' . $photo->image) }}">

                <div class="photo-content">

                    <p>
                        {{ $photo->created_at->diffForHumans() }}
                    </p>

                    <form action="{{ route('photos.destroy', $photo->id) }}" method="POST">
                        @csrf
                        @method('DELETE')

                        <button type="submit" class="delete">
                            Delete
                        </button>
                    </form>

                </div>

            </div>

        @endforeach

    </div>

    <div style="margin-top:30px;">
        {{ $photos->links() }}
    </div>

</div>

</body>
</html>