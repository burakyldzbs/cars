<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Auction;
use Illuminate\Http\JsonResponse;

class AuctionController extends Controller
{
    public function index(): JsonResponse
    {
        $auctions = Auction::with('car')->get();

        return response()->json([
            'success' => true,
            'data' => $auctions,
        ]);
    }

    public function show(int $id): JsonResponse
    {
        $auction = Auction::with(['car', 'bids'])->find($id);

        if (!$auction) {
            return response()->json([
                'success' => false,
                'message' => 'Auction not found.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $auction,
        ]);
    }
}
