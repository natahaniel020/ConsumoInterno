<?php

namespace App\Http\Controllers\Api\Employee;

use App\Http\Controllers\Controller;
use App\Models\Item;
use App\Models\SupplyRequest;
use App\Policies\SupplyRequestPolicy;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SupplyRequestController extends Controller
{
    public function index()
        {
            $requests = SupplyRequest::where('employee_id', auth()->id())
                                    ->orderBy('created_at', 'desc')
                                    ->paginate(10);

            return response()->json($requests);
        }

    public function items()
    {
        $items = Item::where('active', true)
            ->orderBy('name')
            ->get();

        return response()->json($items);
    }

    //------------------------------------------------------------------------------------------------------------
    public function store(Request $request)
    {
        $validated = $request->validate([
            'priority'                 => 'required|in:low,medium,high',
            'notes'                    => 'nullable|string|max:500',
            'items'                    => 'required|array|min:1',
            'items.*.item_id'          => 'required|exists:items,id',
            'items.*.quantity'         => 'required|integer|min:1',
            'items.*.justification'    => 'nullable|string|max:255',
        ]);

        $supplyRequest = DB::transaction(function () use ($validated) {
            $supplyRequest = SupplyRequest::create([
                'employee_id'   => auth()->id(),
                'department_id' => auth()->user()->department_id,
                'priority'      => $validated['priority'],
                'notes'         => $validated['notes'] ?? null,
            ]);

            foreach ($validated['items'] as $item) {
                $supplyRequest->requestItems()->create([
                    'item_id'       => $item['item_id'],
                    'quantity'      => $item['quantity'],
                    'justification' => $item['justification'] ?? null,
                ]);
            }

            return $supplyRequest;
        });

        $supplyRequest->load('requestItems.item');

        return response()->json([
            'message' => 'Solicitud creada correctamente',
            'data'    => $supplyRequest,
        ], 201);
    }
    
    //------------------------------------------------------------------------------------------------------------

    public function show(SupplyRequest $supplyRequest)
    {
        
        $this->authorize('view', $supplyRequest);

        $supplyRequest->load('requestItems.item');

        return response()->json($supplyRequest);
    }


    public function update(Request $request, SupplyRequest $supplyRequest)
    {
        $this->authorize('update', $supplyRequest);

        $validated = $request->validate([
            'priority'                 => 'required|in:low,medium,high',
            'notes'                    => 'nullable|string|max:500',
            'items'                    => 'required|array|min:1',
            'items.*.item_id'          => 'required|exists:items,id',
            'items.*.quantity'         => 'required|integer|min:1',
            'items.*.justification'    => 'nullable|string|max:255',
        ]);

        DB::transaction(function () use ($validated, $supplyRequest) {
            $supplyRequest->update([
                'priority' => $validated['priority'],
                'notes'    => $validated['notes'] ?? null,
            ]);

            $supplyRequest->requestItems()->delete();

            foreach ($validated['items'] as $item) {
                $supplyRequest->requestItems()->create([
                    'item_id'       => $item['item_id'],
                    'quantity'      => $item['quantity'],
                    'justification' => $item['justification'] ?? null,
                ]);
            }
        });

        $supplyRequest->load('requestItems.item');

        return response()->json([
            'message' => 'Solicitud actualizada correctamente',
            'data'    => $supplyRequest,
        ]);
    }

    public function destroy(SupplyRequest $supplyRequest)
    {
        $this->authorize('update', $supplyRequest);

        // elimina primero los ítems relacionados (por seguridad)
        $supplyRequest->requestItems()->delete();
        // elimina la solicitud
        $supplyRequest->delete();


        return response()->json([
            'message' => 'Solicitud eliminada correctaente',
        ]);
    }
    
    


    public function removeItem(SupplyRequest $supplyRequest, $itemId)
    {
        $this->authorize('update', $supplyRequest);

        $supplyRequest->requestItems()->where('id', $itemId)->delete();

        return response()->json([
            'message' => 'Item eliminado correctamente',

        ]);
    }

    public function submit(SupplyRequest $supplyRequest)
    {
        $this->authorize('update', $supplyRequest);

        if ($supplyRequest->requestItems()->count() === 0) {
            return response()->json([
                'message' => 'Debes agregar al menos un ítem antes de enviar',
            ], 422);
        }

        $supplyRequest->update(['status' => 'pending']);

        return response()->json([
            'message' => 'Solicitud enviada correctamente',
            'data'    => $supplyRequest,
        ]);
    }

}

