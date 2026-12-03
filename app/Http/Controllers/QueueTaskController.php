<?php

namespace App\Http\Controllers;

use App\Jobs\ProcessQueueTask;
use App\Models\QueueTask;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class QueueTaskController
{
    public function index(): View
    {
        return view('queue-demo.index', [
            'tasks' => QueueTask::query()->latest()->take(12)->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'max:500'],
            'simulate_failure' => ['sometimes', 'accepted'],
        ]);

        // First save the work we want to do. Its initial status is "queued".
        $task = QueueTask::create([
            'message' => $validated['message'],
            'status' => 'queued',
            'attempts' => 0,
            'simulate_failure' => $request->boolean('simulate_failure'),
        ]);

        // Dispatch means: put a job onto the configured queue connection.
        // Because QUEUE_CONNECTION=database, Laravel inserts a row into jobs.
        ProcessQueueTask::dispatch($task->id);

        return redirect()
            ->route('queue-demo.index')
            ->with('success', 'Task #'.$task->id.' was added to the queue.');
    }

    public function retry(QueueTask $task): RedirectResponse
    {
        abort_unless($task->status === 'failed', 404);

        // This is an app-level retry: make the demo task eligible to succeed,
        // reset its display fields, and dispatch a fresh queued job.
        $task->update([
            'status' => 'queued',
            'result' => null,
            'error' => null,
            'attempts' => 0,
            'simulate_failure' => false,
            'processed_at' => null,
        ]);

        ProcessQueueTask::dispatch($task->id);

        return redirect()
            ->route('queue-demo.index')
            ->with('success', 'Task #'.$task->id.' was queued again with failure simulation turned off.');
    }
}
