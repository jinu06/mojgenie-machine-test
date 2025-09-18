<?php

namespace App\Http\Controllers;

use App\Models\Statement;
use Illuminate\Http\Request;

class StatementController extends Controller
{
    public function index(Request $request)
    {
        $userId = auth()->id();

        $perPage = $request->input('length', 10); // expects 10 from frontend fallback 10
        $start = $request->input('start', 0);

        $query = Statement::with('counterparty')
            ->where('user_id', $userId)
            ->orderByDesc('created_at');

        $total = $query->count();

        $statements = $query->skip($start)->take($perPage)->get();

        $data = $statements->map(function ($stmt) {
            return [
                'date'    => $stmt->created_at->format('Y-m-d h:i A'),
                'type'    => ucfirst($stmt->type),
                'amount'  => ($stmt->type === 'debit' ? '-' : '+') . number_format($stmt->amount, 2),
                'details' => $stmt->reference === 'transfer'
                    ? ($stmt->type === 'debit' ? 'Transfer to ' : 'Transfer from ') . ($stmt->counterparty->name ?? 'N/A')
                    : ucfirst($stmt->reference),
                'balance' => number_format($stmt->balance_after, 2),
            ];
        });

        return response()->json([
            'draw' => intval($request->input('draw')),
            'recordsTotal' => $total,
            'recordsFiltered' => $total,
            'data' => $data,
        ]);
    }
}
