@extends('layouts.app')

@section('title', 'Todos Dashboard - Talenavi')

@section('content')
<!-- Header & Actions -->
<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-8">
    <div>
        <h1 class="text-2xl font-bold text-gray-900">My Todos</h1>
        <p class="text-sm text-gray-500">Manage your tasks and export reports.</p>
    </div>
    <div class="flex gap-3">
        <button onclick="exportExcel()" class="px-4 py-2 bg-white border border-gray-300 text-gray-700 rounded-lg text-sm font-medium hover:bg-gray-50 shadow-sm transition-colors flex items-center gap-2">
            <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
            Export Excel
        </button>
        <a href="/todos/create" class="px-4 py-2 btn-brand text-white rounded-lg text-sm font-medium hover:opacity-90 shadow-sm transition-opacity flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            New Todo
        </a>
    </div>
</div>

<!-- Filter Card -->
<div class="bg-white rounded-[16px] shadow-sm p-5 mb-8 border border-gray-100">
    <h2 class="text-sm font-bold text-gray-700 mb-4 uppercase tracking-wider">Filters</h2>
    <form id="filterForm" onsubmit="handleFilter(event)" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        
        <div>
            <label class="block text-xs font-semibold text-gray-600 mb-1">Title</label>
            <input type="text" id="f_title" class="w-full px-3 py-2 rounded-md border border-gray-200 text-sm focus:ring-1 focus:ring-red-300 focus:border-red-300 outline-none" placeholder="Search title...">
        </div>
        
        <div>
            <label class="block text-xs font-semibold text-gray-600 mb-1">Status</label>
            <select id="f_status" class="w-full px-3 py-2 rounded-md border border-gray-200 text-sm focus:ring-1 focus:ring-red-300 focus:border-red-300 outline-none">
                <option value="">All Statuses</option>
                <option value="pending">Pending</option>
                <option value="open">Open</option>
                <option value="in_progress">In Progress</option>
                <option value="completed">Completed</option>
            </select>
        </div>

        <div>
            <label class="block text-xs font-semibold text-gray-600 mb-1">Priority</label>
            <select id="f_priority" class="w-full px-3 py-2 rounded-md border border-gray-200 text-sm focus:ring-1 focus:ring-red-300 focus:border-red-300 outline-none">
                <option value="">All Priorities</option>
                <option value="low">Low</option>
                <option value="medium">Medium</option>
                <option value="high">High</option>
            </select>
        </div>

        <div class="flex items-end">
            <button type="submit" class="w-full px-4 py-2 bg-gray-900 text-white rounded-md text-sm font-medium hover:bg-gray-800 transition-colors">
                Apply Filters
            </button>
        </div>
    </form>
</div>

<!-- Todo Grid -->
<div id="todoGrid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    <div id="loading" class="col-span-full text-center py-12 text-gray-500">Loading todos...</div>
</div>
@endsection

@section('scripts')
@parent
<script>
    async function fetchTodos(filters = '') {
        const grid = document.getElementById('todoGrid');
        grid.innerHTML = '<div class="col-span-full text-center py-12 text-gray-500">Loading todos...</div>';
        
        try {
            const response = await fetch('/api/todos' + filters);
            const data = await response.json();
            
            grid.innerHTML = '';
            
            if (data.data.length === 0) {
                grid.innerHTML = `
                    <div class="col-span-full bg-white rounded-xl p-12 text-center border border-gray-100 shadow-sm">
                        <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                        <h3 class="text-lg font-bold text-gray-900 mb-1">No tasks found</h3>
                        <p class="text-sm text-gray-500">Create a new todo to get started or adjust your filters.</p>
                    </div>
                `;
                return;
            }

            data.data.forEach(todo => {
                const card = document.createElement('div');
                card.className = 'bg-white p-5 rounded-[16px] shadow-sm border border-gray-100 hover:shadow-md transition-shadow relative overflow-hidden flex flex-col justify-between';
                
                let accentColor = 'bg-gray-400';
                if (todo.status === 'open') accentColor = 'bg-blue-500';
                if (todo.status === 'in_progress') accentColor = 'bg-yellow-400';
                if (todo.status === 'completed') accentColor = 'bg-green-600';
                
                const pBadges = {
                    'low': '<span class="priority-badge priority-low">Low</span>',
                    'medium': '<span class="priority-badge priority-medium">Med</span>',
                    'high': '<span class="priority-badge priority-high">High</span>',
                };

                const sBadges = {
                    'pending': 'Pending', 'open': 'Open', 'in_progress': 'In Progress', 'completed': 'Completed'
                };

                card.innerHTML = `
                    <div>
                        <div class="absolute left-0 top-0 bottom-0 w-1 ${accentColor}"></div>
                        <div class="pl-2">
                            <div class="flex justify-between items-start mb-3">
                                <h3 class="font-bold text-gray-900 text-lg leading-tight w-3/4">${todo.title}</h3>
                                ${pBadges[todo.priority] || ''}
                            </div>
                            
                            <div class="flex items-center gap-2 mb-4 text-sm text-gray-500">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                <span>${todo.assignee || 'Unassigned'}</span>
                            </div>

                            <div class="flex items-center gap-2 mb-4 text-sm text-gray-500">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                <span>${todo.due_date}</span>
                            </div>
                        </div>
                    </div>

                    <div class="pl-2 mt-4 pt-4 border-t border-gray-50 flex justify-between items-center">
                        <div class="flex items-center gap-3">
                            <span class="status-badge status-${todo.status}">${sBadges[todo.status]}</span>
                            <span class="text-xs font-semibold text-gray-400">${todo.time_tracked} hrs</span>
                        </div>
                        <div class="flex items-center gap-4">
                            <a href="/todos/${todo.id}/edit" class="text-xs font-medium text-blue-600 hover:text-blue-800 hover:underline">Edit</a>
                            <button onclick="deleteTodo(${todo.id})" class="text-xs font-medium text-red-600 hover:text-red-800 hover:underline">Delete</button>
                        </div>
                    </div>
                `;
                grid.appendChild(card);
            });
        } catch (err) {
            grid.innerHTML = '<div class="col-span-full text-center py-12 text-red-500">Failed to load todos.</div>';
        }
    }

    function getFilterString() {
        const title = document.getElementById('f_title').value;
        const status = document.getElementById('f_status').value;
        const priority = document.getElementById('f_priority').value;
        
        const params = new URLSearchParams();
        if (title) params.append('title', title);
        if (status) params.append('status', status);
        if (priority) params.append('priority', priority);
        
        return params.toString() ? '?' + params.toString() : '';
    }

    function handleFilter(e) {
        e.preventDefault();
        fetchTodos(getFilterString());
    }

    function exportExcel() {
        const filterStr = getFilterString();
        window.location.href = '/api/todos/export' + filterStr;
    }

    async function deleteTodo(id) {
        if (!confirm("Apakah Anda yakin ingin menghapus todo ini?")) return;
        
        try {
            const res = await fetch('/api/todos/' + id, {
                method: 'DELETE',
                headers: {
                    'Accept': 'application/json'
                }
            });
            if (res.ok) {
                fetchTodos(getFilterString());
            } else {
                alert("Gagal menghapus todo.");
            }
        } catch (err) {
            alert("Koneksi bermasalah.");
        }
    }

    // Initial Load
    fetchTodos();
</script>
@endsection
