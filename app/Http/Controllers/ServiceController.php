<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index() {
        $services = Service::all(); 
        return view('service.index', [
            'services' => $services
        ]);
    }

    public function store(Request $request) {
        Service::create([
            'service_name' => $request->service_name,
            'price' => $request->price,
            'duration' => $request->duration,
            'description' => $request->description
        ]);

        return redirect('/service');
    }

    public function edit($id) {
        $services = Service::findOrFail($id);

        return view('service.edit', [
            'services' => $services
        ]);
    }

    public function update(Request $request, $id) {
        $services = Service::findOrFail($id);

        $services->update([
            'service_name' => $request->service_name,
            'price' => $request->price,
            'duration' => $request->duration,
            'description' => $request->description
        ]);

        return redirect('/service');
    }

    public function destroy($id) {
        $services = Service::findOrFail($id);
        $services->delete();

        
        return redirect('/service');
    }
}
