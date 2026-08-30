```php
<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use Illuminate\Http\Request;

class DriverShipmentController extends Controller
{
    /**
     * Driver Dashboard
     */
    public function dashboard()
    {
        $shipments = Shipment::where('assigned_to', auth()->id())
            ->latest()
            ->get();

        return view('driver.dashboard', [
            'shipments'   => $shipments,
            'total'       => $shipments->count(),
            'assigned'    => $shipments->where('status', 'assigned')->count(),
            'in_transit'  => $shipments->where('status', 'in_transit')->count(),
            'delivered'   => $shipments->where('status', 'delivered')->count(),
        ]);
    }

    /**
     * My Shipments
     */
    public function index()
    {
        $shipments = Shipment::where('assigned_to', auth()->id())
            ->latest()
            ->get();

        return view('driver.shipments', compact('shipments'));
    }

    /**
     * Update shipment status
     */
    public function updateStatus(Request $request, Shipment $shipment)
    {
        // Security: driver can only modify his own shipments
        if ((int) $shipment->assigned_to !== (int) auth()->id()) {
            abort(403);
        }

        $request->validate([
            'status' => 'required|in:in_transit,delivered',
        ]);

        // Prevent invalid status changes
        if (
            $shipment->status === 'assigned'
            && $request->status !== 'in_transit'
        ) {
            return back()->with('error', 'Invalid status transition.');
        }

        if (
            $shipment->status === 'in_transit'
            && $request->status !== 'delivered'
        ) {
            return back()->with('error', 'Invalid status transition.');
        }

        if ($shipment->status === 'delivered') {
            return back()->with('error', 'This shipment is already delivered.');
        }

        $shipment->update([
            'status' => $request->status,
        ]);

        return back()->with(
            'success',
            'Shipment status updated successfully.'
        );
    }
}