<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', "Emran")</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
    <style>

    </style>
</head>
<body>
    @if(session('success'))
        <p>{{session('success')}}</p>
    @endif
    
    @if($errors->any())
        @foreach($errors->all() as $error)

        <ul>
            <li>{{ $error }}</li>
        </ul>

        @endforeach
    @endif

    @yield('content')
</body>
</html>