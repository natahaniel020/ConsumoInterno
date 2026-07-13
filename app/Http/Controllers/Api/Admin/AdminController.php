<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\SupplyRequest;

class AdminController extends Controller
{
    public function index()
    {
        $requests = SupplyRequest::with(['employee', 'department'])
            ->where('status', 'approved')
            ->orderBy('approved_at')
            ->get();

        return response()->json($requests);
    }

    public function show(SupplyRequest $supplyRequest)
    {
        if ($supplyRequest->status !== 'approved') {
            abort(404);
        }

        $supplyRequest->load(['employee', 'department', 'requestItems.item', 'approver']);

        return response()->json($supplyRequest);
    }

    public function deliver(SupplyRequest $supplyRequest)
    {
        if ($supplyRequest->status !== 'approved') {
            return response()->json([
                'message' => 'Solo se pueden entregar solicitudes aprobadas.',
            ], 422);
        }

        $supplyRequest->update([
            'status'       => 'delivered',
            'delivered_at' => now(),
        ]);

        return response()->json([
            'message' => 'Solicitud marcada como entregada correctamente.',
            'data' => $supplyRequest,
        ]);
    }

    public function departments()
    {
        $departments = Department::withCount([
            'supplyRequests',
            'supplyRequests as approved_count'  => fn ($q) => $q->where('status', 'approved'),
            'supplyRequests as rejected_count'  => fn ($q) => $q->where('status', 'rejected'),
            'supplyRequests as delivered_count' => fn ($q) => $q->where('status', 'delivered'),
        ])->orderBy('name')->get();

        return response()->json([
            'total_requests'   => SupplyRequest::count(),
            'approved_count'   => SupplyRequest::where('status', 'approved')->count(),
            'rejected_count'   => SupplyRequest::where('status', 'rejected')->count(),
            'delivered_count'  => SupplyRequest::where('status', 'delivered')->count(),
            'department_stats' => $departments,
        ]);
    }
}