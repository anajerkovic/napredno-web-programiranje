<?php

namespace App\Http\Controllers;

use App\Models\Prijava;
use App\Models\Task;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PrijavaController extends Controller
{
    // Nastavnik: njegovi radovi i studenti koji su se prijavili (poredani po prioritetu)
    public function index(Request $request): View
    {
        $tasks = Task::where('user_id', $request->user()->id)
            ->with([
                'prijave' => fn ($q) => $q->orderBy('prioritet'),
                'prijave.student',
                'prihvaceniStudent',
            ])
            ->latest()
            ->get();

        return view('prijave.index', compact('tasks'));
    }

    public function accept(Request $request, Task $task, Prijava $prijava): RedirectResponse
    {
        // rad mora biti nastavnikov, a prijava mora pripadati tom radu
        abort_unless((int) $task->user_id === (int) $request->user()->id, 403);
        abort_unless((int) $prijava->task_id === (int) $task->id, 404);

        if ($task->accepted_student_id !== null) {
            return back()->with('error', __('A student has already been accepted for this topic.'));
        }

        // BONUS: prihvatiti se smije samo student kojem je ovaj rad prioritet 1
        if ((int) $prijava->prioritet !== 1) {
            return back()->with('error', __('You can only accept a student who chose this topic as priority 1.'));
        }

        $task->accepted_student_id = $prijava->user_id;
        $task->save();

        return back()->with('status', __('Student accepted.'));
    }
}