<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Appointment Management</title>
</head>

<x-app-layout>
    <div class="container">
        <form action="/appointment" method="post">
            @csrf
            <div class="form-group">
                <label for="customer_name">Customer Name: </label>
                <input type="text" name="customer_name" id="customer_name">
            </div>
            <div class="form-group">
                <label for="customer_contact_information">Contact Information: </label>
                <input type="text" name="customer_contact_information" id="customer_contact_information">
            </div>
            <div class="form-group">
                <label for="service_name">Service: </label>
                <select name="service_name" id="service_name">
                    <option value="">-- Select Service --</option>
                    @foreach ($services as $service)
                    <option value="{{ $service->id }}">{{ $service->service_name }} - ₱ {{ $service->price }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label for="appointment_date_time">Appointment Date & Time: </label>
                <input type="datetime-local" name="appointment_date_time" id="appointment_date_time" min="{{ date('Y-m-d\TH:i') }}">
            </div>

            <br>

            <button type="reset" style="background-color: blue; padding: 5px; color: white; border-radius: 10px;">Reset</button>
            <button type="submit" style="background-color: blue; padding: 5px; color: white; border-radius: 10px;">Save Appointment</button>
        </form>

        <hr>

        <table class="salon-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Customer Name</th>
                    <th>Customer Contact Information</th>
                    <th>Service</th>
                    <th>Date & Time</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($appointments as $appointment)
                <tr>
                    <td>{{ $appointment->id }}</td>
                    <td>{{ $appointment->customer_name }}</td>
                    <td>{{ $appointment->customer_contact_information }}</td>
                    <td>{{ $appointment->service->service_name ?? 'N/A' }}</td>
                    <td>{{ $appointment->appointment_date_time }}</td>
                    <td>
                        <a href="/appointment/{{ $appointment->id }}/edit" style="background-color: yellow; padding: 5px; border-radius: 10px;">Edit</a>
                        <form action="/appointment/{{ $appointment->id }}" method="POST" style="display: inline">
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