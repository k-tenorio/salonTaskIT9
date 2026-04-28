<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Service Management</title>
</head>

<x-app-layout>
    <div class="container">
        <form action="/service" method="post">
        @csrf
            <div class="form-group">
                <label for="service_name">Service Name: </label>
                <input type="text" name="service_name" id="service_name">
            </div>
            <div class="form-group">
                <label for="price">Price: </label>
                <input type="number" name="price" id="price">
            </div>
            <div class="form-group">
                <label for="duration">Duration (Minute): </label>
                <input type="number" name="duration" id="duration">
            </div>
            <div class="form-group">
                <label for="description">Description: </label>
                <textarea name="description" id="description" placeholder="Type your message here"></textarea>
            </div>

            <br>
            
            <button type="reset" style="background-color: blue; padding: 5px; color: white; border-radius: 10px;">Reset</button>
            <button type="submit" style="background-color: blue; padding: 5px; color: white; border-radius: 10px;">Save Service</button>
        </form>
        
        <hr>

        <table class="salon-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Service Name</th>
                    <th>Price</th>
                    <th>Duration</th>
                    <th>Description</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($services as $service)
                    <tr>
                        <td>{{ $service->id }}</td>
                        <td>{{ $service->service_name }}</td>
                        <td>{{ $service->price }}</td>
                        <td>{{ $service->duration }}</td>
                        <td>{{ $service->description }}</td> 
                        <td>
                            <a href="/service/{{ $service->id }}/edit" style="background-color: yellow; padding: 5px; border-radius: 10px;">Edit</a>
                            <form action="/service/{{ $service->id }}" method="POST" style="display: inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" style="display:inline; background-color: red; padding: 5px; border-radius: 10px;">Delete</button>
                            </form>
                        </td>
                    </tr>
                
                @endforeach
            </tbody>
            
        </table>
    </div>
</x-app-layout>