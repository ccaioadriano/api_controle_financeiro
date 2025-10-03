<?php

namespace App\Http\Controllers;

use App\Http\Requests\BillCreateRequest;
use App\Http\Requests\BillUpdateRequest;
use App\Http\Resources\BillResource;
use App\Models\Bill;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class BillController extends Controller
{

    public function index(Request $request)
    {

        if ($request->has('status')) {
            $bills = Bill::status($request->status)->get()->toResourceCollection();
        }

        return response()->json($bills ?? Bill::all()->toResourceCollection(), 200);
    }

    public function summary(Request $request)
    {
        $bills = Bill::whereBetween('created_at', [$request->start_date, $request->end_date])->get();

        $totalAmount = $bills->sum('value_to_pay');

        $summary = [
            'total_bills' => $bills->count(),
            'total_amount' => $totalAmount,
            'breakdown' => [
                'paid' => [
                    'count' => $bills->where('status', 'paid')->count(),
                    'amount' => $bills->where('status', 'paid')->sum('value_to_pay'),
                ],
                'pending' => [
                    'count' => $bills->where('status', 'pending')->count(),
                    'amount' => $bills->where('status', 'pending')->sum('value_to_pay'),
                ],
                'overdue' => [
                    'count' => $bills->where('status', 'overdue')->count(),
                    'amount' => $bills->where('status', 'overdue')->sum('value_to_pay'),
                ],
            ]
        ];

        return response()->json($summary, 200);
    }

    public function expiringSoon()
    {
        $bills = Bill::expiringSoon()->get()->toResourceCollection();

        return response()->json($bills, 200);
    }

    public function store(BillCreateRequest $request)
    {

        if (
            !Bill::create([
                "name" => $request->name,
                "value_to_pay" => $request->value_to_pay,
                "expiration_date" => $request->expiration_date,
            ])
        ) {
            return response()->json(["success" => false], 500);
        }


        return response()->json(["success" => true], 201);
    }

    public function show(int $id)
    {
        return response()->json(new BillResource(Bill::findOrFail($id)), 200);
    }

    public function update(BillUpdateRequest $request, int $id)
    {
        $bill = Bill::findOrFail($id);

        if (!$bill) {
            return response()->json(["success" => false, "message" => "Bill not found"], 404);
        }

        if ($request->has('name') || $request->has('value_to_pay') || $request->has('expiration_date') || $request->has('is_paid')) {
            $bill->name = $request->name ?? $bill->name;
            $bill->value_to_pay = $request->value_to_pay ?? $bill->value_to_pay;
            $bill->expiration_date = $request->expiration_date ?? $bill->expiration_date;
            $bill->is_paid = $request->is_paid ?? $bill->is_paid;
        }

        if ($bill->save()) {
            Log::info('Bill updated successfully', ['bill' => $bill, 'request' => $request->all()]);
            return response()->json(["success" => true], 200);
        }

        return response()->json(["success" => false, "message" => "Update failed"], 500);
    }

    public function destroy(int $id)
    {
        $bill = Bill::findOrFail($id);

        if (!$bill) {
            return response()->json(["success" => false, "message" => "Bill not found"], 404);
        }

        if (!$bill->delete()) {
            return response()->json(["success" => false], 500);
        }

        return response()->json(["success" => true], 200);
    }
}
