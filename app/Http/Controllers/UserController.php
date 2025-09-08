<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;

class UserController extends Controller
{
    /**
     * Get user's company
     */
    public function getUserCompany(Request $request): JsonResponse
    {
        try {
            Log::info('UserController getUserCompany called');

            $userIdentifier = $request->get('user_identifier', 'user_123');
            
            // Cari company berdasarkan user_identifier
            $company = Company::where('user_identifier', $userIdentifier)->first();
            
            return response()->json([
                'success' => true,
                'message' => $company ? 'Company retrieved successfully' : 'No company found',
                'data' => $company
            ]);

        } catch (\Exception $e) {
            Log::error('Error in getUserCompany: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve company',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get user's tasks
     */
    public function getUserTasks(Request $request): JsonResponse
    {
        try {
            Log::info('UserController getUserTasks called');

            $userIdentifier = $request->get('user_identifier', 'user_123');
            
            // Cari tasks berdasarkan user_identifier
            $tasks = Task::where('user_identifier', $userIdentifier)->get();
            
            return response()->json([
                'success' => true,
                'message' => 'Tasks retrieved successfully',
                'data' => $tasks
            ]);

        } catch (\Exception $e) {
            Log::error('Error in getUserTasks: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve tasks',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}