<?php 

echo "<pre>";
print_r($duration ?? '');
print_r($file ?? '');
echo "</pre>";

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title> Get Music Duration</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>
    <div class="container-fluid vh-100">
        <div class="container h-100 w-100 d-flex justify-content-center align-items-center">
            <div class="card shadow p-3 w-50">

                <div class="title pb-2 border-bottom border-bottom-primary">
                    <h3 class="text-primary">Get Music Duration</h3>
                </div>

                <form action= {{url('/getAudioDuration')}} method="post" class="mt-3 row px-2" enctype="multipart/form-data">

                    @if(session('duration'))
                        <div class="alert alert-info my-2 fw-bold">
                            Audio Duration: {{ session('duration') }}
                        </div>
                    @endif
                    <div class="mb-3 col-md-12">
                        <label for="" class="form-label fw-bold">Upload Audio File</label>
                        <input type="file" name="musicFile" id="" class="form-control">
                        @csrf

                        @error('musicFile')
                            <small class="text-danger">{{$message}}</small>
                        @enderror
                    </div>

                    <div class="d-grid">
                        <input type="submit" value="Submit" class="btn btn-success">
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>