<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Service Management</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <div class="container">
        <span>
            <a href="/service"><- Back</a>
        </span>
        
        <h1>Edit Service</h1>

        <form action="/service/ {{ $services->id }}" method="post">
        @csrf
        @method('PUT')
        
            <div class="form-group">
                <label for="service_name">Service Name: </label>
                <input type="text" name="service_name" id="service_name" value="{{ $services->service_name }}" required>
            </div>
            <div class="form-group">
                <label for="price">Price: </label>
                <input type="number" name="price" id="price" value="{{  $services->price }}" required>
            </div>
            <div class="form-group">
                <label for="duration">Duration (Minute): </label>
                <input type="number" name="duration" id="duration" value="{{ $services->duration }}" required> 
            </div>
            <div class="form-group">
                <label for="description">Description: </label>
                <textarea name="description" id="description" placeholder="Type your message here">{{ $services->description }}</textarea>
            </div>

            <button type="reset">Reset</button>
            <button type="submit">Update Service</button>
        </form>
</body>
</html>