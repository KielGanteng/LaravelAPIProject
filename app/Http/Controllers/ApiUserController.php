<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Task;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class ApiUserController extends Controller
{
    /**
     * Get user's company data
     */
    public function getUserCompany(Request $request): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'user_identifier' => 'required|string'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'user_identifier diperlukan',
                    'errors' => $validator->errors()
                ], 422);
            }

            $company = Company::forUser($request->user_identifier)->first();
            
            return response()->json([
                'success' => true,
                'message' => $company ? 'Berhasil mengambil data perusahaan' : 'Perusahaan tidak ditemukan',
                'data' => $company
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error in getUserCompany: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data perusahaan',
                'error' => config('app.debug') ? $e->getMessage() : 'Internal server error'
            ], 500);
        }
    }

    /**
     * Get user's tasks
     */
    public function getUserTasks(Request $request): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'user_identifier' => 'required|string'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'user_identifier diperlukan',
                    'errors' => $validator->errors()
                ], 422);
            }
            
            $userIdentifier = $request->user_identifier;
            $tasks = Task::forUser($userIdentifier)->with('company')->get();

            return response()->json([
                'success' => true,
                'message' => 'Berhasil mengambil daftar tugas',
                'data' => $tasks
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error in getUserTasks: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil daftar tugas',
                'error' => config('app.debug') ? $e->getMessage() : 'Internal server error'
            ], 500);
        }
    }

    /**
     * Get user's events
     */
    public function getUserEvents(Request $request): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'user_identifier' => 'required|string'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'user_identifier diperlukan',
                    'errors' => $validator->errors()
                ], 422);
            }

            $userIdentifier = $request->user_identifier;
            $events = Event::forUser($userIdentifier)->with(['company', 'task'])->get();

            return response()->json([
                'success' => true,
                'message' => 'Berhasil mengambil daftar events',
                'data' => $events
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error in getUserEvents: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil daftar events',
                'error' => config('app.debug') ? $e->getMessage() : 'Internal server error'
            ], 500);
        }
    }

    /**
     * Get dashboard data
     */
    public function getDashboardData(Request $request): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'user_identifier' => 'required|string'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'user_identifier diperlukan',
                    'errors' => $validator->errors()
                ], 422);
            }

            $userIdentifier = $request->user_identifier;

            // Get company
            $company = Company::forUser($userIdentifier)->first();
            
            // Get counts
            $eventsCount = Event::forUser($userIdentifier)->count();
            $tasksCount = $company ? $company->tasks()->count() : 0;
            $upcomingEvents = Event::forUser($userIdentifier)
                                  ->where('date', '>=', now())
                                  ->count();

            $dashboardData = [
                'company' => $company,
                'stats' => [
                    'total_events' => $eventsCount,
                    'total_tasks' => $tasksCount,
                    'upcoming_events' => $upcomingEvents,
                    'has_company' => $company !== null
                ]
            ];

            return response()->json([
                'success' => true,
                'message' => 'Berhasil mengambil data dashboard',
                'data' => $dashboardData
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error in getDashboardData: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data dashboard',
                'error' => config('app.debug') ? $e->getMessage() : 'Internal server error'
            ], 500);
        }
    }
}
