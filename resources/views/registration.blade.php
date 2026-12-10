<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    @if(session('success'))
    <p>{{ session('success') }}</p>
    @endif

    <form action="{{route('register.store')}}" method='post'>
        @csrf 
        <label>Full Name: </label>
        <input type="text" name="fullname"> <br>
        <label>Email: </label>
        <input type="email" name="email"> <br>
        <label>Phone No. </label>
        <input type="number" name="phoneno"> <br>
        <label>Password </label>
        <input type="password" name="password"> <br>
        <button type="submit"> Register </button>
    </form>
</body>
</html>