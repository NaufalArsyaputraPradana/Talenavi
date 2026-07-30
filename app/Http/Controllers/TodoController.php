<?php

namespace App\Http\Controllers;

use App\Models\Todo;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\TodoExport;

class TodoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = $this->buildFilterQuery($request);
        $todos = $query->orderBy('due_date', 'asc')->get();
        
        return response()->json([
            'message' => 'Todos retrieved successfully',
            'data' => $todos
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string',
            'assignee' => 'nullable|string',
            'due_date' => 'required|date|after_or_equal:today',
            'time_tracked' => 'numeric',
            'status' => 'in:pending,open,in_progress,completed',
            'priority' => 'nullable|in:low,medium,high',
        ]);

        if (!isset($validated['status'])) {
            $validated['status'] = 'pending';
        }
        if (!isset($validated['time_tracked'])) {
            $validated['time_tracked'] = 0;
        }

        $todo = Todo::create($validated);

        return response()->json([
            'message' => 'Todo created successfully',
            'data' => $todo
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Todo $todo)
    {
        return response()->json([
            'message' => 'Todo retrieved successfully',
            'data' => $todo
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Todo $todo)
    {
        $validated = $request->validate([
            'title' => 'required|string',
            'assignee' => 'nullable|string',
            'due_date' => 'required|date',
            'time_tracked' => 'nullable|numeric|min:0',
            'status' => 'nullable|in:pending,open,in_progress,completed',
            'priority' => 'nullable|in:low,medium,high',
        ]);

        $todo->update($validated);

        return response()->json([
            'message' => 'Todo updated successfully',
            'data' => $todo
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Todo $todo)
    {
        $todo->delete();

        return response()->json([
            'message' => 'Todo deleted successfully'
        ]);
    }

    /**
     * Export the specified resource to Excel.
     */
    public function export(Request $request)
    {
        $query = $this->buildFilterQuery($request);
        $todos = $query->get();

        return Excel::download(new TodoExport($todos), 'todos.xlsx');
    }

    /**
     * Helper method to build filter query
     */
    private function buildFilterQuery(Request $request)
    {
        $query = Todo::query();

        // 1. Title filtering (partial match)
        if ($request->has('title') && $request->input('title') !== null) {
            $query->where('title', 'like', '%' . $request->input('title') . '%');
        }

        // 2. Assignee filtering (multiple strings separated by commas)
        if ($request->has('assignee') && $request->input('assignee') !== null) {
            $assignees = array_map('trim', explode(',', $request->input('assignee')));
            $query->whereIn('assignee', $assignees);
        }

        // 3. Due date filtering (range of dates)
        if ($request->has('start') && $request->input('start') !== null) {
            $query->whereDate('due_date', '>=', $request->input('start'));
        }
        if ($request->has('end') && $request->input('end') !== null) {
            $query->whereDate('due_date', '<=', $request->input('end'));
        }

        // 4. Time tracked filtering (range of numeric values)
        if ($request->has('min') && $request->input('min') !== null) {
            $query->where('time_tracked', '>=', $request->input('min'));
        }
        if ($request->has('max') && $request->input('max') !== null) {
            $query->where('time_tracked', '<=', $request->input('max'));
        }

        // 5. Status filtering (multiple strings separated by commas)
        if ($request->has('status') && $request->input('status') !== null) {
            $statuses = array_map('trim', explode(',', $request->input('status')));
            $query->whereIn('status', $statuses);
        }

        // 6. Priority filtering (multiple strings separated by commas)
        if ($request->has('priority') && $request->input('priority') !== null) {
            $priorities = array_map('trim', explode(',', $request->input('priority')));
            $query->whereIn('priority', $priorities);
        }

        return $query;
    }
}
