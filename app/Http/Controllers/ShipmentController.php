<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreShipmentRequest;
use App\Http\Requests\UpdateShipmentRequest;
use App\Models\Shipment;
use App\Models\User;
use Illuminate\Http\Request;

class ShipmentController extends Controller
{
    /**
     * Dashboard
     */
    public function dashboard()
    {
        return view('dashboard', [
            'users' => User::count(),

            'total' => Shipment::count(),

            'pending' => Shipment::where('status', 'pending')->count(),

            'assigned' => Shipment::where('status', 'assigned')->count(),

            'in_transit' => Shipment::where('status', 'in_transit')->count(),

            'delivered' => Shipment::where('status', 'delivered')->count(),

            'revenue' => Shipment::sum('price'),

            'latestShipments' => Shipment::with(['creator', 'driver'])
                ->latest()
                ->take(5)
                ->get(),
        ]);
    }


    /**
     * Display all shipments
     */
    public function index(Request $request)
    {
        $query = Shipment::with(['creator', 'driver']);

        /*
        |--------------------------------------------------------------------------
        | Search
        |--------------------------------------------------------------------------
        */

        if ($request->filled('search')) {

            $search = $request->search;

            $query->where(function ($q) use ($search) {

                $q->where('tracking_number', 'like', "%{$search}%")
                    ->orWhere('sender_name', 'like', "%{$search}%")
                    ->orWhere('receiver_name', 'like', "%{$search}%")
                    ->orWhere('sender_phone', 'like', "%{$search}%")
                    ->orWhere('receiver_phone', 'like', "%{$search}%");
            });
        }


        /*
        |--------------------------------------------------------------------------
        | Status Filter
        |--------------------------------------------------------------------------
        */

        if ($request->filled('status')) {

            $query->where(
                'status',
                $request->status
            );
        }


        /*
        |--------------------------------------------------------------------------
        | Get Shipments
        |--------------------------------------------------------------------------
        */

        $shipments = $query
            ->latest()
            ->get();


        return view(
            'shipments.index',
            compact('shipments')
        );
    }


    /**
     * Show create shipment form
     */
    public function create()
    {
        $drivers = User::role('livreur')->get();

        return view(
            'shipments.create',
            compact('drivers')
        );
    }


    /**
     * Store new shipment
     */
    public function store(StoreShipmentRequest $request)
    {
        Shipment::create([
            ...$request->validated(),

            'created_by' => auth()->id(),
        ]);

        return redirect()
            ->route('shipments.index')
            ->with(
                'success',
                'Expédition créée avec succès.'
            );
    }


    /**
     * Display shipment details
     */
    public function show(Shipment $shipment)
    {
        $shipment->load([
            'creator',
            'driver'
        ]);

        return view(
            'shipments.show',
            compact('shipment')
        );
    }


    /**
     * Show edit shipment form
     */
    public function edit(Shipment $shipment)
    {
        $drivers = User::role('livreur')->get();

        return view(
            'shipments.edit',
            compact(
                'shipment',
                'drivers'
            )
        );
    }


    /**
     * Update shipment
     */
    public function update(
        UpdateShipmentRequest $request,
        Shipment $shipment
    ) {

        $data = $request->validated();

        $shipment->update($data);

        return redirect()
            ->route('shipments.index')
            ->with(
                'success',
                'Expédition modifiée avec succès.'
            );
    }


    /**
     * Delete shipment
     */
    public function destroy(Shipment $shipment)
    {
        $shipment->delete();

        return redirect()
            ->route('shipments.index')
            ->with(
                'success',
                'Expédition supprimée avec succès.'
            );
    }
}