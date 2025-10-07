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
        $query = Bill::query();

        if ($request->has('status')) {
            $query->status($request->status);
        }

        if ($request->has('start_date') && $request->has('end_date')) {
            $query->betweenDates($request->start_date, $request->end_date);
        }

        if ($request->has('category')) {
            $query->category($request->category);
        }

        $bills = $query->orderBy('created_at', 'desc')->paginate(10);

        return BillResource::collection($bills);
    }

    public function summary(Request $request)
    {
        $startDate = $request->input('start_date', now()->startOfMonth()->toDateString());
        $endDate = $request->input('end_date', now()->endOfMonth()->toDateString());


        $bills = Bill::query()
            ->orderBy('created_at')
            ->betweenDates($startDate, $endDate)
            ->get();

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
            ],
        ];

        return response()->json($summary, 200);
    }

    public function expiringSoon()
    {
        $bills = Bill::expiringSoon()->orderBy('created_at')->paginate(10);

        return BillResource::collection($bills);
    }

    public function store(BillCreateRequest $request)
    {
        if (
            !$bill = Bill::create($request->validated())
        ) {
            return response()->json(["success" => false], 500);
        }

        return response()->json(["success" => true, "data" => new BillResource($bill)], 201);
    }

    public function saveAll(Request $request)
    {
        $data = $request->validate([
            'bills' => 'required|array',
            'bills.*.name' => 'required|string',
            'bills.*.value_to_pay' => 'required|numeric',
            'bills.*.expiration_date' => 'required|date',
        ]);

        $createdBills = [];

        foreach ($data['bills'] as $billData) {
            $createdBills[] = Bill::create($billData);
        }

        return response()->json([
            'success' => true,
            'data' => BillResource::collection($createdBills),
        ], 201);
    }

    public function show(int $id)
    {
        return new BillResource(Bill::findOrFail($id));
    }

    public function update(BillUpdateRequest $request, int $id)
    {
        $bill = Bill::findOrFail($id);

        if (!$bill) {
            return response()->json(["success" => false, "message" => "Bill not found"], 404);
        }

        $bill->fill($request->validated());

        if ($bill->save()) {
            Log::info('Bill updated successfully', ['bill' => $bill, 'request' => $request->all()]);
            return response()->json(["success" => true, "data" => new BillResource($bill)], 200);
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
