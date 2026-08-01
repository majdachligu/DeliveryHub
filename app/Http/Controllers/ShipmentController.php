<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreShipmentRequest;
use App\Http\Requests\UpdateShipmentRequest;
use App\Models\Shipment;
use App\Models\User;

class ShipmentController extends Controller
{
    public function dashboard()
    {
        return view('dashboard', [
            'users'      => User::count(),
            'total'      => Shipment::count(),
            'pending'    => Shipment::where('status', 'pending')->count(),
            'assigned'   => Shipment::where('status', 'assigned')->count(),
            'in_transit' => Shipment::where('status', 'in_transit')->count(),
            'delivered'  => Shipment::where('status', 'delivered')->count(),
            'revenue'    => Shipment::sum('price'),
        ]);
    }


    public function index()
    {
        $shipments = Shipment::latest()->get();

        return view('shipments.index', compact('shipments'));
    }


    public function create()
    {
        return view('shipments.create');
    }


    public function store(StoreShipmentRequest $request)
    {
        Shipment::create([
            ...$request->validated(),
            'created_by' => auth()->id(),
        ]);

        return redirect()
            ->route('shipments.index')
            ->with('success', 'Expédition créée avec succès.');
    }


    public function show(Shipment $shipment)
    {
        return view('shipments.show', compact('shipment'));
    }


    public function edit(Shipment $shipment)
    {
        return view('shipments.edit', compact('shipment'));
    }


    public function update(UpdateShipmentRequest $request, Shipment $shipment)
    {
        $shipment->update($request->validated());

        return redirect()
            ->route('shipments.index')
            ->with('success', 'Expédition modifiée avec succès.');
    }


    public function destroy(Shipment $shipment)
    {
        $shipment->delete();

        return redirect()
            ->route('shipments.index')
            ->with('success', 'Expédition supprimée avec succès.');
    }
}