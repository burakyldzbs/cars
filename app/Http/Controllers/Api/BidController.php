<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Auction;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class BidController extends Controller
{
    public function store(Request $request, int $id): JsonResponse
    {
        $validated = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'amount' => ['required', 'numeric', 'min:0.01'],
        ]);

        $auction = Auction::find($id);

        if (!$auction) {
            return response()->json([
                'success' => false,
                'message' => 'Auction not found.',
            ], 404);
        }

        if ($auction->status !== 'active') {
            return response()->json([
                'success' => false,
                'message' => 'Auction is not active.',
            ], 422);
        }

        if ($validated['amount'] <= $auction->current_price) {

            Log::warning('Bid rejected: amount is too low', [
                'auction_id' => $auction->id,
                'user_id' => $validated['user_id'],
                'bid_amount' => $validated['amount'],
                'current_price' => $auction->current_price,
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Bid must be higher than current price.',
            ], 422);
        }

        $bid = DB::transaction(function () use ($auction, $validated) {
            $bid = $auction->bids()->create([
                'user_id' => $validated['user_id'],
                'amount' => $validated['amount'],
            ]);

            $auction->update([
                'current_price' => $validated['amount'],
            ]);

            return $bid;
        });

        Log::info('New bid placed', [
            'auction_id' => $auction->id,
            'bid_id' => $bid->id,
            'amount' => $bid->amount,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Bid placed successfully.',
            'data' => $bid,
        ], 201);
    }
}
