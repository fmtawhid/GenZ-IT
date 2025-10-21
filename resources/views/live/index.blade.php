

<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">

    <title>Live class</title>
  </head>
  <body class="container">
    <h1 class="text-center my-5">Create a Room</h1>


    <table class="table table-border">
        <tr>
            <td>id</td>
            <td>name</td>
            <td>url</td>
        </tr>
        @foreach ($record as $item)
            <tr>
                <td>{{$item['recordingId']}}</td>
                <td>{{$item['recordingName']}}</td>
                <td>{{$item['recordingUrl']}}</td>
            </tr>
        @endforeach
    </table>


    <div class="mb-4">
        <form action="/create-meeting" method="POST">
            @csrf
            <input type="text" name="name" placeholder="Meeting Name" required>
            <button type="submit" class="btn btn-primary">Create Meeting</button>
        </form>
    </div>



    <form action="{{route('join.meeting')}}" method="POST">
        @csrf
        <input type="text" placeholder="Name" name="name">
        <input type="text" placeholder="M ID" name="id">
        <input type="text" placeholder="A PW" name="password">

        <button class="btn btn-primary">join Metting</button>
    </form>


    <h1 class="text-center my-3">Recordings</h1>
    <ul>
        {{-- @foreach($record as $recording)
            <li>
                <li>{{$recording['recordingUrl']}}</li>
            </li>
        @endforeach --}}
    </ul>

  

    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
  </body>
</html>