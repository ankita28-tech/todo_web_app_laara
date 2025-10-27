<?php

namespace App\Http\Controllers;

use App\Models\Todo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Exception;

class TodoController extends Controller
{
   
    public function index()
    {
        try {
            $todos = Todo::orderBy('updated_at', 'desc')->get();
            return response()->json([
                'status' => 'success',
                'data' => $todos
            ], 200);
        } catch (Exception $e) {
            Log::error('Error fetching todos: '.$e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to fetch todos.'
            ], 500);
        }
    }

  
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'title' => 'required|string|max:50|regex:/^[A-Za-z0-9 ]+$/',
                'task_status' => 'nullable|in:todo,work,done'
            ]);

            // Prevent numeric-only titles
            if (preg_match('/^\d+$/', $validated['title'])) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Title cannot be only numbers.'
                ], 422);
            }

            $todo = Todo::create($validated);

            return response()->json([
                'status' => 'success',
                'message' => 'Todo created successfully.',
                'todo' => $todo
            ], 201);

        } catch (Exception $e) {
            Log::error('Error creating todo: '.$e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to create todo.'
            ], 500);
        }
    }

  
        public function show($id)
        {
            try {
                $todo = Todo::findOrFail($id);

                return response()->json([
                    'status' => 'success',
                    'data' => $todo
                ], 200);

            } catch (ModelNotFoundException $e) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Todo not found.'
                ], 404);
            } catch (Exception $e) {
                Log::error('Error fetching todo: ' . $e->getMessage());
                return response()->json([
                    'status' => 'error',
                    'message' => 'Failed to fetch todo.'
                ], 500);
            }
        }

    public function update(Request $request, $id)
    {
        try {
            $validated = $request->validate([
                'title' => 'sometimes|required|string|max:50|regex:/^[A-Za-z0-9 ]+$/',
                'task_status' => 'nullable|in:todo,work,done'
            ]);

            if (isset($validated['title']) && preg_match('/^\d+$/', $validated['title'])) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Title cannot be only numbers.'
                ], 422);
            }

            $todo = Todo::findOrFail($id);
            $todo->update($validated);

            return response()->json([
                'status' => 'success',
                'message' => 'Todo updated successfully.',
                'todo' => $todo
            ], 200);

        } catch (ModelNotFoundException $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Todo not found.'
            ], 404);
        } catch (Exception $e) {
            Log::error('Error updating todo: '.$e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to update todo.'
            ], 500);
        }
    }

    /**
     * Delete todo
     */
    public function destroy($id)
    {
        try {
            $todo = Todo::findOrFail($id);
            $todo->delete();

            return response()->json([
                'status' => 'success',
                'message' => 'Todo deleted successfully.'
            ], 200);

        } catch (ModelNotFoundException $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Todo not found.'
            ], 404);
        } catch (Exception $e) {
            Log::error('Error deleting todo: '.$e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to delete todo.'
            ], 500);
        }
    }
}
