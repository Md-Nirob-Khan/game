<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Spin;
use App\Models\Transaction;
use App\Models\Setting;
use App\Rules\BangladeshPhoneNumber;
use App\Services\SlotGameService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    protected $slotGameService;

    public function __construct(SlotGameService $slotGameService)
    {
        $this->slotGameService = $slotGameService;
    }

    /**
     * Get all users
     */
    public function getUsers(Request $request): JsonResponse
    {
        $perPage = $request->get('per_page', 15);
        $users = User::with(['spins', 'transactions'])
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $users
        ]);
    }

    /**
     * Get all spins
     */
    public function getSpins(Request $request): JsonResponse
    {
        $perPage = $request->get('per_page', 15);
        $spins = Spin::with('user')
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $spins
        ]);
    }

    /**
     * Get all transactions
     */
    public function getTransactions(Request $request): JsonResponse
    {
        $perPage = $request->get('per_page', 15);
        $transactions = Transaction::with('user')
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $transactions
        ]);
    }

    /**
     * Adjust user balance
     */
    public function adjustUserBalance(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'user_id' => 'required|exists:users,id',
            'amount' => 'required|numeric',
            'type' => 'required|in:add,subtract',
            'note' => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation errors',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = User::findOrFail($request->user_id);
        $amount = $request->amount;
        $type = $request->type;
        $note = $request->note ?? 'Admin balance adjustment';

        if ($type === 'subtract' && $user->balance < $amount) {
            return response()->json([
                'success' => false,
                'message' => 'Insufficient balance to subtract'
            ], 400);
        }

        DB::transaction(function () use ($user, $amount, $type, $note) {
            $adjustmentAmount = $type === 'add' ? $amount : -$amount;
            $user->increment('balance', $adjustmentAmount);

            Transaction::create([
                'user_id' => $user->id,
                'type' => 'admin_adjustment',
                'amount' => $adjustmentAmount,
                'balance_after' => $user->fresh()->balance,
                'note' => $note,
            ]);
        });

        return response()->json([
            'success' => true,
            'message' => 'Balance adjusted successfully',
            'data' => [
                'user' => $user->fresh(),
                'adjustment' => $type === 'add' ? $amount : -$amount
            ]
        ]);
    }

    /**
     * Update game settings
     */
    public function updateGameSettings(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'reels' => 'nullable|integer|min:3|max:10',
            'symbols' => 'nullable|array',
            'payouts' => 'nullable|array',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation errors',
                'errors' => $validator->errors()
            ], 422);
        }

        $settings = $request->only(['reels', 'symbols', 'payouts']);
        $this->slotGameService->updateSettings($settings);

        return response()->json([
            'success' => true,
            'message' => 'Game settings updated successfully',
            'data' => $this->slotGameService->getGameSettings()
        ]);
    }

    /**
     * Get game statistics
     */
    public function getGameStats(): JsonResponse
    {
        $totalUsers = User::count();
        $totalSpins = Spin::count();
        $totalBets = Spin::sum('bet_amount');
        $totalWins = Spin::sum('win_amount');
        $houseEdge = $totalBets > 0 ? (($totalBets - $totalWins) / $totalBets) * 100 : 0;

        $recentSpins = Spin::with('user')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return response()->json([
            'success' => true,
            'data' => [
                'total_users' => $totalUsers,
                'total_spins' => $totalSpins,
                'total_bets' => $totalBets,
                'total_wins' => $totalWins,
                'house_edge' => round($houseEdge, 2),
                'recent_spins' => $recentSpins
            ]
        ]);
    }

    /**
     * Create admin user
     */
    public function createAdmin(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'phone_number' => ['required', 'string', 'unique:users', new BangladeshPhoneNumber],
            'password' => 'required|string|min:8|confirmed',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation errors',
                'errors' => $validator->errors()
            ], 422);
        }

        $admin = User::create([
            'name' => $request->name,
            'phone_number' => $request->phone_number,
            'password' => bcrypt($request->password),
            'role' => 'admin',
            'balance' => 0,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Admin user created successfully',
            'data' => $admin
        ], 201);
    }
}
