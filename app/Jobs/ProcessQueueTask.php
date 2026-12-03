<?php

namespace App\Jobs;

use App\Models\QueueTask;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use RuntimeException;
use Throwable;

/**
 * This job is placed onto the queue when a user submits a message.
 * The queue worker executes the handle() method later.
 */
class ProcessQueueTask implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /** Maximum number of attempts before Laravel marks the job as failed. */
    public int $tries = 3;

    /** Wait this many seconds before trying a failed job again. */
    public int $backoff = 3;

    public function __construct(public int $taskId)
    {
        // Keep only the database record ID in the queued payload.
    }

    public function handle(): void
    {
        $task = QueueTask::find($this->taskId);

        // The task may have been deleted while it was waiting in the queue.
        if (! $task) {
            return;
        }

        // This line runs only after a queue worker has picked up the job.
        $task->update([
            'status' => 'processing',
            'attempts' => $this->attempts(),
            'error' => null,
        ]);

        // This is an intentional switch to help you learn failed jobs/retries.
        if ($task->simulate_failure) {
            throw new RuntimeException('Demo failure: the checkbox asked this job to fail.');
        }

        // A short delay makes the background work visible when testing locally.
        sleep(5);

        $task->update([
            'status' => 'completed',
            'result' => 'Processed successfully: '.$task->message,
            'processed_at' => now(),
            'error' => null,
        ]);
    }

    /**
     * Laravel calls failed() after the job has used all allowed attempts.
     */
    public function failed(Throwable $exception): void
    {
        QueueTask::whereKey($this->taskId)->update([
            'status' => 'failed',
            'error' => $exception->getMessage(),
        ]);
    }
}
