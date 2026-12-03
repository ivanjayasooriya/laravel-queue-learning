@extends('layouts.app')

@section('content')
    <header class="hero">
        <h1>Laravel Queue Learning</h1>
        <p>A tiny project to see how a queued job waits, gets picked up by a worker, and finishes in the background.</p>
    </header>

    @if (session('success'))
        <div class="notice success">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="notice error">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <section class="panel">
        <h2>1. Put a task onto the queue</h2>
        <form method="POST" action="{{ route('queue-demo.store') }}">
            @csrf
            <label for="message">Message to process</label>
            <textarea id="message" name="message" maxlength="500" required placeholder="Example: Send a welcome email to Alex">{{ old('message') }}</textarea>

            <label class="check">
                <input type="checkbox" name="simulate_failure" value="1" {{ old('simulate_failure') ? 'checked' : '' }}>
                <span><strong>Simulate a failure</strong><br>For learning only: the job will throw an exception, retry up to 3 times, and then become a failed job.</span>
            </label>

            <button type="submit">Add task to queue</button>
        </form>
        <div class="hint">
            <strong>Important:</strong> Submitting the form does not run the slow work. It saves a task and dispatches a job. Start the worker in a second terminal to process it.
        </div>
    </section>

    <section class="panel">
        <div class="task-head">
            <div>
                <h2>2. Watch your tasks</h2>
                <p>Refresh this page after the worker processes a task.</p>
            </div>
            <a class="button muted-button" href="{{ route('queue-demo.index') }}">Refresh status</a>
        </div>

        @forelse ($tasks as $task)
            <article class="task">
                <div class="task-head">
                    <div class="task-message">#{{ $task->id }} — {{ $task->message }}</div>
                    <span class="status {{ $task->status }}">{{ $task->status }}</span>
                </div>
                <div class="meta">
                    Attempts: {{ $task->attempts }}
                    · Created: {{ $task->created_at->format('Y-m-d H:i:s') }}
                    @if ($task->processed_at)
                        · Processed: {{ $task->processed_at->format('Y-m-d H:i:s') }}
                    @endif
                    @if ($task->simulate_failure)
                        · Failure simulation: ON
                    @endif
                </div>

                @if ($task->result)
                    <div class="result">{{ $task->result }}</div>
                @endif

                @if ($task->error)
                    <div class="failure">Error: {{ $task->error }}</div>
                @endif

                @if ($task->status === 'failed')
                    <form class="inline-form" method="POST" action="{{ route('queue-demo.retry', $task) }}">
                        @csrf
                        <button class="muted-button" type="submit">Retry this task successfully</button>
                    </form>
                @endif
            </article>
        @empty
            <div class="empty">No tasks yet. Submit the first message above.</div>
        @endforelse
    </section>

    <section class="panel">
        <h2>3. Run the queue worker</h2>
        <p>Open another terminal in this project folder and run:</p>
        <p><code>php artisan queue:work -v</code></p>
        <p>The worker keeps running and waits for jobs. Leave it open while testing. Press <code>Ctrl + C</code> to stop it.</p>
    </section>
@endsection
