@extends('layouts.app')

@section('title', 'Edit Todo - Talenavi')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-6 flex items-center gap-3">
        <a href="/todos" class="text-gray-400 hover:text-gray-600 transition-colors">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
        </a>
        <h1 class="text-2xl font-bold text-gray-900">Edit Todo</h1>
    </div>

    <div class="bg-white rounded-[20px] shadow-sm border border-gray-100 overflow-hidden">
        <div id="loading" class="p-12 text-center text-gray-500">Loading todo...</div>
        
        <form id="editTodoForm" onsubmit="updateTodo(event)" class="p-6 md:p-8 flex flex-col gap-5 hidden">
            <input type="hidden" id="e_id">
            
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1.5">Title *</label>
                <input type="text" id="e_title" required class="w-full px-4 py-3 rounded-lg border border-gray-200 text-sm focus:ring-1 focus:ring-red-300 outline-none" placeholder="Task title">
            </div>
            
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1.5">Assignee</label>
                <input type="text" id="e_assignee" class="w-full px-4 py-3 rounded-lg border border-gray-200 text-sm focus:ring-1 focus:ring-red-300 outline-none" placeholder="John Doe">
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1.5">Due Date *</label>
                    <input type="date" id="e_due_date" required class="w-full px-4 py-3 rounded-lg border border-gray-200 text-sm focus:ring-1 focus:ring-red-300 outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1.5">Time Tracked (hrs)</label>
                    <input type="number" step="0.1" id="e_time_tracked" class="w-full px-4 py-3 rounded-lg border border-gray-200 text-sm focus:ring-1 focus:ring-red-300 outline-none" placeholder="0">
                </div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1.5">Status</label>
                    <select id="e_status" class="w-full px-4 py-3 rounded-lg border border-gray-200 text-sm focus:ring-1 focus:ring-red-300 outline-none bg-white">
                        <option value="pending">Pending</option>
                        <option value="open">Open</option>
                        <option value="in_progress">In Progress</option>
                        <option value="completed">Completed</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1.5">Priority</label>
                    <select id="e_priority" class="w-full px-4 py-3 rounded-lg border border-gray-200 text-sm focus:ring-1 focus:ring-red-300 outline-none bg-white">
                        <option value="low">Low</option>
                        <option value="medium">Medium</option>
                        <option value="high">High</option>
                    </select>
                </div>
            </div>

            <div class="mt-6 pt-6 border-t border-gray-100 flex justify-end gap-3">
                <a href="/todos" class="px-5 py-2.5 text-sm font-medium text-gray-600 bg-gray-100 hover:bg-gray-200 rounded-lg transition-colors flex items-center">Cancel</a>
                <button type="submit" id="btnSubmit" class="px-5 py-2.5 text-sm font-medium text-white btn-brand hover:opacity-90 rounded-lg shadow-sm transition-opacity">Update Todo</button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
@parent
<script>
    // Extract ID from URL (e.g. /todos/1/edit)
    const todoId = window.location.pathname.split('/')[2];

    async function loadTodo() {
        try {
            const res = await fetch(`/api/todos/${todoId}`);
            if (res.ok) {
                const data = await res.json();
                const todo = data.data;
                
                document.getElementById('e_id').value = todo.id;
                document.getElementById('e_title').value = todo.title;
                document.getElementById('e_assignee').value = todo.assignee || '';
                document.getElementById('e_due_date').value = todo.due_date;
                document.getElementById('e_time_tracked').value = todo.time_tracked;
                document.getElementById('e_status').value = todo.status;
                document.getElementById('e_priority').value = todo.priority || '';

                document.getElementById('loading').classList.add('hidden');
                document.getElementById('editTodoForm').classList.remove('hidden');
            } else {
                document.getElementById('loading').innerText = "Todo not found.";
            }
        } catch (e) {
            document.getElementById('loading').innerText = "Failed to load todo.";
        }
    }

    async function updateTodo(e) {
        e.preventDefault();
        const btn = document.getElementById('btnSubmit');
        btn.disabled = true;
        btn.innerText = "Updating...";

        const payload = {
            title: document.getElementById('e_title').value,
            assignee: document.getElementById('e_assignee').value,
            due_date: document.getElementById('e_due_date').value,
            time_tracked: document.getElementById('e_time_tracked').value,
            status: document.getElementById('e_status').value,
            priority: document.getElementById('e_priority').value
        };

        try {
            const res = await fetch(`/api/todos/${todoId}`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify(payload)
            });
            
            if (res.ok) {
                window.location.href = '/todos';
            } else {
                const errorData = await res.json();
                alert("Failed to update todo: " + (errorData.message || JSON.stringify(errorData.errors)));
            }
        } catch (err) {
            alert("Error connecting to server.");
        } finally {
            btn.disabled = false;
            btn.innerText = "Update Todo";
        }
    }

    loadTodo();
</script>
@endsection
