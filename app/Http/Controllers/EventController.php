<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Company;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class EventController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        try {
            $perPage = $request->get('per_page', 10);
            $page = $request->get('page', 1);
            
            // Validasi per_page
            if (!in_array($perPage, [5, 10, 25, 50])) {
                $perPage = 10;
            }
            
            // Tambahkan eager loading untuk relasi company dan task
            $events = Event::with(['company:id_perusahaan,nama_perusahaan', 'task:id_tugas,nama_tugas'])
                          ->orderBy('created_at', 'desc')
                          ->paginate($perPage, ['*'], 'page', $page);
            
            return response()->json([
                'success' => true,
                'data' => [
                    'data' => $events->items(),
                    'current_page' => $events->currentPage(),
                    'per_page' => $events->perPage(),
                    'total' => $events->total(),
                    'last_page' => $events->lastPage(),
                    'from' => $events->firstItem() ?: 0,
                    'to' => $events->lastItem() ?: 0,
                    'links' => [
                        'first' => $events->url(1),
                        'last' => $events->url($events->lastPage()),
                        'prev' => $events->previousPageUrl(),
                        'next' => $events->nextPageUrl()
                    ]
                ],
                'message' => 'Events retrieved successfully'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve events',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    
    // Metode show dengan lazy loading
    public function show($id): JsonResponse
    {
        try {
            // Lazy loading pada 'company' dan 'task'
            $event = Event::find($id);

            if (!$event) {
                return response()->json([
                    'success' => false,
                    'message' => 'Event not found'
                ], 404);
            }
            
            // Akses relasi untuk memicu lazy loading
            $event->company;
            $event->task;

            return response()->json([
                'success' => true,
                'data' => $event,
                'message' => 'Event retrieved successfully'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve event',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function store(Request $request): JsonResponse
    {
        try {
            $validatedData = $request->validate([
                'title' => 'required|string|max:255',
                'description' => 'nullable|string',
                'date' => 'required|date',
                'id_perusahaan' => 'nullable|integer|exists:company,id_perusahaan',
                'id_tugas' => 'nullable|integer|exists:task,id_tugas',
            ]);

            $event = Event::create($validatedData);

            // Lazy loading relasi setelah event dibuat
            $event->load('company', 'task');

            return response()->json([
                'success' => true,
                'data' => $event,
                'message' => 'Event created successfully'
            ], 201);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to create event',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function update(Request $request, $id): JsonResponse
    {
        try {
            $event = Event::find($id);

            if (!$event) {
                return response()->json([
                    'success' => false,
                    'message' => 'Event not found'
                ], 404);
            }

            $validatedData = $request->validate([
                'title' => 'required|string|max:255',
                'description' => 'nullable|string',
                'date' => 'required|date',
                'id_perusahaan' => 'nullable|integer|exists:company,id_perusahaan',
                'id_tugas' => 'nullable|integer|exists:task,id_tugas',
            ]);

            $event->update($validatedData);

            // Lazy loading relasi setelah event diperbarui
            $event->load('company', 'task');

            return response()->json([
                'success' => true,
                'data' => $event,
                'message' => 'Event updated successfully'
            ], 200);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update event',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function destroy($id): JsonResponse
    {
        try {
            $event = Event::find($id);

            if (!$event) {
                return response()->json([
                    'success' => false,
                    'message' => 'Event not found'
                ], 404);
            }

            $event->delete();

            return response()->json([
                'success' => true,
                'message' => 'Event deleted successfully'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete event',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // Method tambahan untuk mendapatkan data untuk dropdown/select
    public function getFormData(): JsonResponse
    {
        try {
            $companies = Company::select('id_perusahaan', 'nama_perusahaan')
                               ->orderBy('nama_perusahaan', 'asc')
                               ->get();
            $tasks = Task::select('id_tugas', 'nama_tugas')
                        ->orderBy('nama_tugas', 'asc')
                        ->get();

            return response()->json([
                'success' => true,
                'data' => [
                    'companies' => $companies,
                    'tasks' => $tasks
                ],
                'message' => 'Form data retrieved successfully'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve form data',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
