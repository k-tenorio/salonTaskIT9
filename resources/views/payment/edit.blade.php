<!DOCTYPE html>
<html>
<head>
    <title>Edit Payment</title>
</head>
<body>

<h2>Edit Payment</h2>

<form action="/payment/update/{{ $payment->id }}" method="POST">
    @csrf

    <label>Appointment:</label>
    <select name="appointment_id">
        @foreach($appointments as $appointment)
            <option value="{{ $appointment->id }}"
                {{ $appointment->id == $payment->appointment_id ? 'selected' : '' }}>
                {{ $appointment->customer_name }}
            </option>
        @endforeach
    </select><br><br>

    <label>Amount:</label>
    <input type="number" name="amount" value="{{ $payment->amount }}"><br><br>

    <label>Payment Date:</label>
    <input type="datetime-local" name="payment_date" value="{{ $payment->payment_date }}"><br><br>

    <label>Status:</label>
    <select name="status">
        <option value="Paid" {{ $payment->status == 'Paid' ? 'selected' : '' }}>Paid</option>
        <option value="Unpaid" {{ $payment->status == 'Unpaid' ? 'selected' : '' }}>Unpaid</option>
    </select><br><br>

    <button type="submit">Update</button>
</form>

</body>
</html><!DOCTYPE html>
<html>
<head>
    <title>Edit Payment</title>
</head>
<body>
