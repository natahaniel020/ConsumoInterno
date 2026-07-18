<?php

namespace App\Http\Controllers\Api\Manager;

use App\Http\Controllers\Controller;
use App\Models\SupplyRequest;
use Illuminate\Http\Request;

class ManagerController extends Controller
{
    public function dashboard()
    {
        return view('manager.dashboard', [
            'pendingCount'            => SupplyRequest::where('status', 'pending')->count(),
            'approvedCount'           => SupplyRequest::where('status', 'approved')->count(),
            'rejectedCount'           => SupplyRequest::where('status', 'rejected')->count(),
            'deliveredCount'          => SupplyRequest::where('status', 'delivered')->count(),
            'approvedWaitingDelivery' => SupplyRequest::with('employee')
                                            ->where('status', 'approved')
                                            ->orderBy('approved_at')
                                            ->take(8)
                                            ->get(),
        ]);
    }
    /**
     * Lista todas las solicitudes enviadas (pendientes, aprobadas, rechazadas).
     * El administrador ve todas, no solo las propias.
     */
    public function index()
    {
        $requests = SupplyRequest::with(['employee', 'department'])
            ->withCount('requestItems')
            ->where('department_id', auth()->user()->department_id)
            ->where('status','pending')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return response()->json($requests);
    }

    /**
     * Detalle completo de una solicitud con sus ítems.
     */
    public function show(SupplyRequest $supplyRequest)
    {
        // Solo solicitudes que ya fueron enviadas
        if ($supplyRequest->status === 'draft') {
            abort(404);
        }

        $supplyRequest->load(['employee', 'department', 'requestItems.item', 'approver']);

        return response()->json($supplyRequest);
    }

    /**
     * Aprueba una solicitud pendiente.
     */
    public function approve(Request $request, SupplyRequest $supplyRequest)
    {
        if ($supplyRequest->status !== 'pending') {
            return response()->json([
                'message' => 'Solo se pueden aprobar solicitudes en estado pendiente.'
            ],422);
        }

        $supplyRequest->update([
            'status'      => 'approved',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);

        return response()->json([
            'message' => 'Solicitud aprobada correctamente .',
            'data'  => $supplyRequest,
        ]);
    }

    /**
     * Rechaza una solicitud pendiente.
     */
    public function reject(Request $request, SupplyRequest $supplyRequest)
    {
        if ($supplyRequest->status !== 'pending') {
            return response()->json([
                    'message' => 'Solo se pueden rechazar solicitudes en estado pendiente.',
            ],422);
        }

        $supplyRequest->update([
            'status'      => 'rejected',
            'approved_by' => auth()->id(),   // registra quién rechazó
            'approved_at' => now(),
        ]);

        return response()->json([
            'message' => 'Solicitud rechazada.',
            'data' => $supplyRequest,
        ]);
    }
} 