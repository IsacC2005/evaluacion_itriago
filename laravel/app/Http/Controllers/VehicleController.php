<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Vehicle;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class VehicleController extends Controller
{
    /** Construye la query aplicando los filtros del request. */
    private function filtered(Request $request)
    {
        $query = Vehicle::query()->with('category');

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('brand', 'like', "%{$search}%")
                    ->orWhere('model', 'like', "%{$search}%")
                    ->orWhere('license_plate', 'like', "%{$search}%");
            });
        }
        if ($request->filled('category')) {
            $query->where('category_id', $request->input('category'));
        }
        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }
        if ($request->filled('year_min')) {
            $query->where('year', '>=', $request->input('year_min'));
        }
        if ($request->filled('year_max')) {
            $query->where('year', '<=', $request->input('year_max'));
        }

        return $query->latest();
    }

    public function index(Request $request)
    {
        $vehicles = $this->filtered($request)->get();
        $categories = Category::orderBy('name')->get();

        return view('vehicles.index', [
            'vehicles' => $vehicles,
            'categories' => $categories,
            'statuses' => Vehicle::STATUSES,
            'filters' => $request->all(),
        ]);
    }

    public function create()
    {
        return view('vehicles.form', [
            'vehicle' => new Vehicle(),
            'categories' => Category::orderBy('name')->get(),
            'statuses' => Vehicle::STATUSES,
        ]);
    }

    public function store(Request $request)
    {
        Vehicle::create($this->validateData($request));
        return redirect()->route('vehicles.index')->with('success', 'Vehículo registrado.');
    }

    public function edit(Vehicle $vehicle)
    {
        return view('vehicles.form', [
            'vehicle' => $vehicle,
            'categories' => Category::orderBy('name')->get(),
            'statuses' => Vehicle::STATUSES,
        ]);
    }

    public function update(Request $request, Vehicle $vehicle)
    {
        $vehicle->update($this->validateData($request, $vehicle->id));
        return redirect()->route('vehicles.index')->with('success', 'Vehículo actualizado.');
    }

    public function destroy(Vehicle $vehicle)
    {
        $vehicle->delete();
        return redirect()->route('vehicles.index')->with('success', 'Vehículo eliminado.');
    }

    public function exportPdf(Request $request)
    {
        $vehicles = $this->filtered($request)->get();
        $pdf = Pdf::loadView('vehicles.pdf', [
            'vehicles' => $vehicles,
            'statuses' => Vehicle::STATUSES,
        ])->setPaper('a4', 'landscape');

        return $pdf->download('vehiculos.pdf');
    }

    private function validateData(Request $request, ?int $ignoreId = null): array
    {
        $plateRule = 'required|string|max:20|unique:vehicles,license_plate';
        if ($ignoreId) {
            $plateRule .= ',' . $ignoreId;
        }

        return $request->validate([
            'category_id' => 'required|exists:categories,id',
            'brand' => 'required|string|max:80',
            'model' => 'required|string|max:80',
            'year' => 'required|integer|min:1900|max:2100',
            'license_plate' => $plateRule,
            'color' => 'nullable|string|max:40',
            'price' => 'required|numeric|min:0',
            'status' => 'required|in:available,maintenance,sold',
        ]);
    }
}
