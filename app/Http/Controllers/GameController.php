<?php

namespace App\Http\Controllers;

use App\Services\SlotGameService;
use App\Models\Spin;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;

class GameController extends Controller
{
    protected $slotGameService;

    public function __construct(SlotGameService $slotGameService)
    {
        $this->slotGameService = $slotGameService;
    }

    /**
     * Spin the slot machine
     */
    public function spin(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'bet_amount' => 'required|numeric|min:0.01|max:1000',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation errors',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = auth()->user();
        $betAmount = $request->bet_amount;

        if ($user->balance < $betAmount) {
            return response()->json([
                'success' => false,
                'message' => 'Insufficient balance'
            ], 400);
        }

        $result = $this->slotGameService->spin($user, $betAmount);

        if (!$result['success']) {
            return response()->json($result, 400);
        }

        return response()->json([
            'success' => true,
            'message' => 'Spin completed successfully',
            'data' => [
                'spin_result' => $result['spin']->spin_result,
                'win_amount' => $result['win_amount'],
                'multiplier' => $result['multiplier'],
                'is_bonus' => $result['is_bonus'],
                'new_balance' => $result['new_balance'],
                'bet_amount' => $betAmount
            ]
        ]);
    }

    /**
     * Get user's spin history
     */
    public function getSpins(Request $request): JsonResponse
    {
        $user = auth()->user();
        $perPage = $request->get('per_page', 10);
        
        $spins = $user->spins()
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $spins
        ]);
    }

    /**
     * Get user's transaction history
     */
    public function getTransactions(Request $request): JsonResponse
    {
        $user = auth()->user();
        $perPage = $request->get('per_page', 10);
        
        $transactions = $user->transactions()
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $transactions
        ]);
    }

    /**
     * Get game settings
     */
    public function getGameSettings(): JsonResponse
    {
        $settings = $this->slotGameService->getGameSettings();

        return response()->json([
            'success' => true,
            'data' => $settings
        ]);
    }

    /**
     * Get user profile and balance
     */
    public function getUserProfile(): JsonResponse
    {
        $user = auth()->user();
        
        return response()->json([
            'success' => true,
            'data' => [
                'id' => $user->id,
                'name' => $user->name,
                'phone_number' => $user->phone_number,
                'role' => $user->role,
                'balance' => $user->balance,
                'created_at' => $user->created_at,
            ]
        ]);
    }
}
