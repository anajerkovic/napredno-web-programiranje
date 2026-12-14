<?php

namespace App\Http\Controllers;

use App\Models\Prijava;
use App\Models\Task;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudentController extends Controller
{
    private const MAX_PRIJAVA = 5;

    // Popis radova na koje se student može prijaviti + njegove prijave
    public function tasks(Request $request): View
    {
        $uid = $request->user()->id;

        $moje = Prijava::where('user_id', $uid)
            ->with('task.nastavnik')
            ->orderBy('prioritet')
            ->get();

        $prijavljeno = $moje->keyBy('task_id');

        // prioriteti od 1 do 5 koje još nije iskoristio
        $slobodni = array_values(array_diff(
            range(1, self::MAX_PRIJAVA),
            $moje->pluck('prioritet')->map(fn ($p) => (int) $p)->all()
        ));

        // samo radovi za koje još nije prihvaćen nijedan student
        $tasks = Task::whereNull('accepted_student_id')
            ->with('nastavnik')
            ->latest()
            ->get();

        return view('student.tasks', compact('moje', 'prijavljeno', 'slobodni', 'tasks'));
    }

    public function apply(Request $request, Task $task): RedirectResponse
    {
        $uid = $request->user()->id;

        $data = $request->validate([
            'prioritet' => ['required', 'integer', 'between:1,5'],
        ]);

        if ($task->accepted_student_id !== null) {
            return back()->with('error', __('This topic already has an accepted student.'));
        }
        if (Prijava::where('user_id', $uid)->where('task_id', $task->id)->exists()) {
            return back()->with('error', __('You have already applied for this topic.'));
        }
        // BONUS: najviše 5 prijava
        if (Prijava::where('user_id', $uid)->count() >= self::MAX_PRIJAVA) {
            return back()->with('error', __('You can apply for at most 5 topics.'));
        }
        if (Prijava::where('user_id', $uid)->where('prioritet', $data['prioritet'])->exists()) {
            return back()->with('error', __('That priority is already used for another topic.'));
        }

        $prijava = new Prijava();
        $prijava->task_id   = $task->id;
        $prijava->user_id   = $uid;
        $prijava->prioritet = $data['prioritet'];
        $prijava->save();

        return back()->with('status', __('Application submitted.'));
    }

    public function withdraw(Request $request, Prijava $prijava): RedirectResponse
    {
        abort_unless((int) $prijava->user_id === (int) $request->user()->id, 403);

        if ((int) $prijava->task->accepted_student_id === (int) $request->user()->id) {
            return back()->with('error', __('You cannot withdraw an accepted application.'));
        }

        $prijava->delete();

        return back()->with('status', __('Application withdrawn.'));
    }
}