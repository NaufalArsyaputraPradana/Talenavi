@extends('layouts.app')

@section('title', 'Create Todo - Talenavi')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-6 flex items-center gap-3">
        <a href="/todos" class="text-gray-400 hover:text-gray-600 transition-colors">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
        </a>
        <h1 class="text-2xl font-bold text-gray-900">Create New Todo</h1>
    </div>

    <div class="bg-white rounded-[20px] shadow-sm border border-gray-100 overflow-hidden">
        <form id="createTodoForm" onsubmit="createTodo(event)" class="p-6 md:p-8 flex flex-col gap-5">
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1.5">Title *</label>
                <input type="text" id="c_title" required class="w-full px-4 py-3 rounded-lg border border-gray-200 text-sm focus:ring-1 focus:ring-red-300 outline-none" placeholder="Task title">
            </div>
            
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1.5">Assignee</label>
                <input type="text" id="c_assignee" class="w-full px-4 py-3 rounded-lg border border-gray-200 text-sm focus:ring-1 focus:ring-red-300 outline-none" placeholder="John Doe">
            </div>
            
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1.5">Due Date *</label>
                <input type="date" id="c_due_date" required class="w-full px-4 py-3 rounded-lg border border-gray-200 text-sm focus:ring-1 focus:ring-red-300 outline-none">
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1.5">Status</label>
                    <select id="c_status" class="w-full px-4 py-3 rounded-lg border border-gray-200 text-sm focus:ring-1 focus:ring-red-300 outline-none bg-white">
                        <option value="pending">Pending</option>
                        <option value="open">Open</option>
                        <option value="in_progress">In Progress</option>
                        <option value="completed">Completed</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1.5">Priority</label>
                    <select id="c_priority" class="w-full px-4 py-3 rounded-lg border border-gray-200 text-sm focus:ring-1 focus:ring-red-300 outline-none bg-white">
                        <option value="low">Low</option>
                        <option value="medium">Medium</option>
                        <option value="high">High</option>
                    </select>
                </div>
            </div>

            <div class="mt-6 pt-6 border-t border-gray-100 flex justify-end gap-3">
                <a href="/todos" class="px-5 py-2.5 text-sm font-medium text-gray-600 bg-gray-100 hover:bg-gray-200 rounded-lg transition-colors flex items-center">Cancel</a>
                <button type="submit" id="btnSubmit" class="px-5 py-2.5 text-sm font-medium text-white btn-brand hover:opacity-90 rounded-lg shadow-sm transition-opacity">Save Todo</button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
@parent
<script>
    document.getElementById('c_due_date').min = new Date().toISOString().split('T')[0];

    async function createTodo(e) {
        e.preventDefault();
        const btn = document.getElementById('btnSubmit');
        btn.disabled = true;
        btn.innerText = "Saving...";

        const payload = {
            title: document.getElementById('c_title').value,
            assignee: document.getElementById('c_assignee').value,
            due_date: document.getElementById('c_due_date').value,
            status: document.getElementById('c_status').value,
            priority: document.getElementById('c_priority').value
        };

        try {
            const res = await fetch('/api/todos', {
                method: 'POST',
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
                alert("Failed to create todo: " + (errorData.message || JSON.stringify(errorData.errors)));
            }
        } catch (err) {
            alert("Error connecting to server.");
        } finally {
            btn.disabled = false;
            btn.innerText = "Save Todo";
        }
    }
</script>
@endsection
