<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Service;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    public function index() {
        $appointments = Appointment::all(); 
        $services = Service::all();
        return view('appointment.index', [
            'appointments' => $appointments,
            'services' => $services
        ]);
    }

    public function store(Request $request) {
        Appointment::create([
            'service_id' => $request->service_name,
            'customer_name' => $request->customer_name,
            'customer_contact_information' => $request->customer_contact_information,
            'appointment_date_time' => $request->appointment_date_time
        ]);

        return redirect('/appointment');
    }

    public function edit($id) {
        $appointments = Appointment::findOrFail($id);
        $services = Service::all();

        return view('appointment.edit', [
            'appointments' => $appointments,
            'services' => $services
        ]);
    }

    public function update(Request $request, $id) {
        $appointments = Appointment::findOrFail($id);

        $appointments->update([
            'service_id' => $request->service_name,
            'customer_name' => $request->customer_name,
            'customer_contact_information' => $request->customer_contact_information,
            'appointment_date_time' => $request->appointment_date_time
        ]);

        return redirect('/appointment');
    }

    public function destroy($id) {
        $appointments = Appointment::findOrFail($id);
        $appointments->delete();

        return redirect('/appointment');
    }
}
