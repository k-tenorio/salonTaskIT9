<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Appointment Management</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
    <div class="container">
        <span>
            <a href="/appointment"><- Back</a>
        </span>
        
        <h1>Edit Appointment</h1>

        <form action="/appointment/ {{ $appointments->id }}" method="post">
        @csrf
        @method('PUT')
        
            <div class="form-group">
                <label for="customer_name">Customer Name: </label>
                <input type="text" name="customer_name" id="customer_name" value="{{ $appointments->customer_name }}" required>
            </div>
            <div class="form-group">
                <label for="customer_contact_information">Contact Information: </label>
                <input type="text" name="customer_contact_information" id="customer_contact_information" value="{{ $appointments->customer_contact_information }}" required>
            </div>
            <div class="form-group" >
                <label for="service_name">Service: </label>
                <select name="service_name" id="service_name">
                    <option value="">-- Select Service --</option>
                    @foreach ($services as $service)
                        <option value="{{ $service->id }}" {{ $appointments->service_id == $service->id ? 'selected' : '' }}>
                            {{ $service->service_name }} - ₱ {{ $service->price }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label for="appointment_date_time">Appointment Date & Time: </label>
                <input type="datetime-local" name="appointment_date_time" id="appointment_date_time" value="{{ $appointments->appointment_date_time }}" required>
            </div>

            <button type="reset">Reset</button>
            <button type="submit">Update Appointment</button>
        </form>
    </div>
</body>
</html>