<html>

<head>
    <title>Payment Management</title>
</head>

<x-app-layout>
    <div class="container">
        <form action="/payment/store" method="POST">
            @csrf

            <div class="form-group">
                <label>Appointment:</label>
                <select name="appointment_id">
                    @foreach($appointments as $appointment)
                    <option value="{{ $appointment->id }}">
                        {{ $appointment->customer_name }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Amount:</label>
                <input type="number" name="amount"><br><br>
            </div>

            <div class="form-group">
                <label>Payment Date:</label>
                <input type="datetime-local" name="payment_date" min="{{ date('Y-m-d\TH:i') }}"><br><br>
            </div>

            <div class="form-group">
                <label>Status:</label>
                <select name="status">
                    <option value="Paid">Paid</option>
                    <option value="Unpaid">Unpaid</option>
                </select><br><br>
            </div>

            <br>

            <button type="submit" style="background-color: blue; padding: 5px; color: white; border-radius: 10px;">Save</button>
        </form>

        <hr>

        <h2>Payment History</h2>

        <table border="1" class="salon-table">
            <tr>
                <th>Customer</th>
                <th>Service</th>
                <th>Amount</th>
                <th>Date</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>

            @foreach($payments as $payment)
            <tr>
                <td>{{ $payment->appointment->customer_name ?? 'N/A' }}</td>
                <td>{{ $payment->appointment->service->service_name ?? 'N/A' }}</td>
                <td>{{ $payment->amount }}</td>
                <td>{{ $payment->payment_date }}</td>
                <td>{{ $payment->status }}</td>
                <td>
                    <a href="/payment/edit/{{ $payment->id }}" style="background-color: yellow; padding: 5px; border-radius: 10px;">Edit</a>
                    <form action="/payment/{{ $payment->id }}" method="POST" style="display: inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" style="display:inline; background-color: red; padding: 5px; border-radius: 10px;">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach

        </table>
    </div>
</x-app-layout>