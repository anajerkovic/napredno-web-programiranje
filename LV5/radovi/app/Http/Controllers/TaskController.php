<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TaskController extends Controller
{
    public function index(Request $request): View
    {
        $tasks = Task::where('user_id', $request->user()->id)
            ->withCount('prijave')
            ->with('prihvaceniStudent')
            ->latest()
            ->get();

        return view('tasks.index', compact('tasks'));
    }

    public function create(): View
    {
        return view('tasks.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'naziv_rada'    => ['required', 'string', 'max:255'],
            'naziv_rada_en' => ['required', 'string', 'max:255'],
            'zadatak_rada'  => ['required', 'string'],
            'tip_studija'   => ['required', Rule::in(array_keys(Task::TIPOVI))],
        ]);

        $task = new Task($data);
        $task->user_id = $request->user()->id; // nastavnik koji je dodao rad
        $task->save();

        return redirect()->route('tasks.index')->with('status', __('Thesis topic added.'));
    }

    public function destroy(Request $request, Task $task): RedirectResponse
    {
        abort_unless((int) $task->user_id === (int) $request->user()->id, 403);

        $task->delete();

        return redirect()->route('tasks.index')->with('status', __('Thesis topic deleted.'));
    }
}