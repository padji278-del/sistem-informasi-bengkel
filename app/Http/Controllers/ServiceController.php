<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Vehicle;
use App\Models\Mechanic;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::with(['vehicle.customer', 'mechanic'])
            ->latest()
            ->get();

        return view('services.index', compact('services'));
    }

    public function create()
    {
        $vehicles = Vehicle::with('customer')->get();
        $mechanics = Mechanic::where('status', 'aktif')->get();

        return view('services.create', compact('vehicles', 'mechanics'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'mechanic_id' => 'nullable|exists:mechanics,id',
            'service_code' => 'required|string|max:255|unique:services,service_code',
            'complaint' => 'required|string',
            'description' => 'nullable|string',
            'service_cost' => 'required|numeric|min:0',
            'status' => ['required', Rule::in(['menunggu', 'dikerjakan', 'selesai'])],
            'service_date' => 'required|date',
        ]);

        Service::create($validated);

        return redirect()->route('services.index')
            ->with('success', 'Data servis berhasil ditambahkan.');
    }

    public function edit(Service $service)
    {
        $vehicles = Vehicle::with('customer')->get();
        $mechanics = Mechanic::where('status', 'aktif')->get();

        return view('services.edit', compact('service', 'vehicles', 'mechanics'));
    }

    public function update(Request $request, Service $service)
    {
        $validated = $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'mechanic_id' => 'nullable|exists:mechanics,id',
            'service_code' => [
                'required',
                'string',
                'max:255',
                Rule::unique('services', 'service_code')->ignore($service->id),
            ],
            'complaint' => 'required|string',
            'description' => 'nullable|string',
            'service_cost' => 'required|numeric|min:0',
            'status' => ['required', Rule::in(['menunggu', 'dikerjakan', 'selesai'])],
            'service_date' => 'required|date',
        ]);

        $service->update($validated);

        return redirect()->route('services.index')
            ->with('success', 'Data servis berhasil diperbarui.');
    }

    public function destroy(Service $service)
    {
        $service->delete();

        return redirect()->route('services.index')
            ->with('success', 'Data servis berhasil dihapus.');
    }
}
