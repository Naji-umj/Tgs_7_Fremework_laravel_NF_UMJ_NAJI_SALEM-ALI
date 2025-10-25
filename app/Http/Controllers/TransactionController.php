<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    // 🔹 عرض جميع المعاملات
    public function index()
    {
        $transactions = Transaction::with(['customer', 'book'])->get();
        return response()->json($transactions);
    }

    // 🔹 عرض معاملة واحدة حسب ID
    public function show($id)
    {
        $transaction = Transaction::with(['customer', 'book'])->find($id);

        if (!$transaction) {
            return response()->json(['message' => 'Data transaksi tidak ditemukan'], 404);
        }

        return response()->json($transaction);
    }

    // 🔹 إضافة معاملة جديدة (مُعدّل ليتوافق مع بيانات Postman)
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'book_id' => 'required|exists:books,id',
            'quantity' => 'required|numeric',
            'total_price' => 'required|numeric',
        ]);

        $transaction = Transaction::create([
            'customer_id' => $request->user_id,
            'book_id' => $request->book_id,
            'quantity' => $request->quantity,
            'total_amount' => $request->total_price,
            'order_number' => 'ORD-' . time(), // رقم طلب تلقائي
        ]);

        return response()->json([
            'message' => 'Transaksi berhasil ditambahkan',
            'data' => $transaction
        ], 201);
    }

    // 🔹 تحديث بيانات معاملة
    public function update(Request $request, $id)
    {
        $transaction = Transaction::find($id);

        if (!$transaction) {
            return response()->json(['message' => 'Data transaksi tidak ditemukan'], 404);
        }

        $request->validate([
            'user_id' => 'sometimes|exists:users,id',
            'book_id' => 'sometimes|exists:books,id',
            'quantity' => 'sometimes|numeric',
            'total_price' => 'sometimes|numeric',
        ]);

        $transaction->update([
            'customer_id' => $request->user_id ?? $transaction->customer_id,
            'book_id' => $request->book_id ?? $transaction->book_id,
            'quantity' => $request->quantity ?? $transaction->quantity,
            'total_amount' => $request->total_price ?? $transaction->total_amount,
        ]);

        return response()->json([
            'message' => 'Transaksi berhasil diperbarui',
            'data' => $transaction
        ]);
    }

    // 🔹 حذف معاملة
    public function destroy($id)
    {
        $transaction = Transaction::find($id);

        if (!$transaction) {
            return response()->json(['message' => 'Data transaksi tidak ditemukan'], 404);
        }

        $transaction->delete();

        return response()->json(['message' => 'Transaksi berhasil dihapus']);
    }
}