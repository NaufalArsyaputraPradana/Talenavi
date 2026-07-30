<?php

namespace App\Exports;

use App\Models\Todo;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class TodoExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    protected $todos;

    public function __construct(Collection $todos)
    {
        $this->todos = $todos;
    }

    public function collection()
    {
        // Calculate totals for the summary row
        $totalTodos = $this->todos->count();
        $totalTimeTracked = $this->todos->sum('time_tracked');

        // Create a summary row object (we use an array mapped differently or just a dummy object)
        $summaryRow = (object)[
            'title' => 'SUMMARY: Total Todos = ' . $totalTodos,
            'assignee' => '',
            'due_date' => '',
            'time_tracked' => $totalTimeTracked,
            'status' => '',
            'priority' => '',
            'is_summary' => true,
        ];

        // Push summary row to the end of the collection
        return $this->todos->push($summaryRow);
    }

    public function headings(): array
    {
        return [
            'Title',
            'Assignee',
            'Due Date',
            'Time Tracked',
            'Status',
            'Priority',
        ];
    }

    public function map($todo): array
    {
        if (isset($todo->is_summary) && $todo->is_summary) {
            return [
                $todo->title,
                '',
                '',
                $todo->time_tracked,
                '',
                '',
            ];
        }

        return [
            $todo->title,
            $todo->assignee,
            $todo->due_date,
            $todo->time_tracked,
            $todo->status,
            $todo->priority,
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1    => ['font' => ['bold' => true]],
        ];
    }
}
