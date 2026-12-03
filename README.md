# Laravel Queue Learning Project

A small Laravel 13 application that demonstrates the database queue driver, queued jobs, workers, retry attempts, and failed jobs. It uses a simple message-processing task so you can focus on the queue concepts instead of business logic.

## 1. Requirements

- PHP 8.3 or newer (PHP 8.4 is fine)
- Composer 2
- SQLite PDO extension enabled in PHP (the default setup uses SQLite)

This ZIP contains the complete application source code. It does not include Laravel's `vendor/` dependencies; Composer downloads those on your computer during setup.

## 2. Install and run on Windows

Open PowerShell or Command Prompt in the extracted project folder.

```bash
composer install
```

If `.env` was not created automatically, copy `.env.example` to `.env`:

```powershell
Copy-Item .env.example .env
```

Generate the Laravel application key:

```bash
php artisan key:generate
```

The project includes an empty SQLite database file at `database/database.sqlite`. Run all migrations:

```bash
php artisan migrate
```

Start the web server in Terminal 1:

```bash
php artisan serve
```

Open <http://127.0.0.1:8000>.

Start the queue worker in Terminal 2 (same project folder):

```bash
php artisan queue:work -v
```

Keep both terminals running while you test. To stop the worker, press `Ctrl + C` in Terminal 2.

> Important: the `.env` file must contain `QUEUE_CONNECTION=database`. This project uses a database-backed queue so pending jobs are stored in the `jobs` table.

## 3. First experiment: a successful job

1. Open the web page.
2. Enter a message such as `Prepare the welcome email`.
3. Leave **Simulate a failure** unchecked and click **Add task to queue**.
4. The task appears with the `queued` status.
5. Look at Terminal 2. The worker should report that it processed a job.
6. Refresh the browser page. After about five seconds, the task should show `completed`.

### See the queue before the worker processes it

For this experiment, stop the queue worker with `Ctrl + C` before submitting a new task. Submit a message in the browser and do not start the worker yet.

In the database, inspect these two tables:

- `queue_tasks`: the application record, whose status remains `queued`.
- `jobs`: the actual queued job waiting for a worker.

Start `php artisan queue:work -v` again. Laravel takes the job from `jobs`, runs it, and removes the queue row when successful. The application record in `queue_tasks` becomes `processing`, then `completed`.

## 4. Second experiment: retries and failed jobs

1. Make sure the worker is running.
2. Submit another message, but this time tick **Simulate a failure**.
3. The job intentionally throws an exception. The worker attempts it up to three times, waiting three seconds between retries.
4. After the final failed attempt, refresh the page. The task should show `failed` and its error message.
5. Inspect the `failed_jobs` table. Laravel stores the failed job details there.
6. Click **Retry this task successfully**. The app resets the task's demo failure flag and dispatches a new job. The worker should process it successfully.

The retry button is an application-level retry: it creates a new queue dispatch. Laravel also provides lower-level commands such as `php artisan queue:failed`, `php artisan queue:retry all`, and `php artisan queue:forget <id>` for failed queue records.

## 5. What is happening? (the complete flow)

```text
Browser submits the form
          |
          v
QueueTaskController@store
          |
          +--> Insert a row into queue_tasks (status = queued)
          |
          +--> ProcessQueueTask::dispatch(task ID)
                         |
                         v
              Database queue connection
                         |
                         v
                 Insert a row into jobs
                         |
              (the HTTP response is returned)

          A separate terminal runs: php artisan queue:work
                         |
                         v
                 Worker reserves the job
                         |
                         v
              ProcessQueueTask::handle()
                         |
                 status = processing
                         |
                   do the work
                         |
                  +------+------+
                  |             |
               success        exception
                  |             |
                  v             v
             completed      retry up to 3 times
                                |
                         still failing after 3?
                                |
                                v
                    failed_jobs + failed() method
```

### Important terms

| Term | Meaning in this project |
|---|---|
| Queue | A waiting area for work that should happen later. Here it is the database `jobs` table. |
| Job | A PHP class describing the work. Here it is `app/Jobs/ProcessQueueTask.php`. |
| Dispatch | Putting a job onto the queue. Here it is `ProcessQueueTask::dispatch($task->id)`. |
| Queue connection / driver | The system Laravel uses to store queued jobs. Here it is `database`. |
| Worker | A separate process that takes jobs from the queue and executes them. Here it is `php artisan queue:work`. |
| `handle()` | The method Laravel calls to perform the job's work. |
| Retry / attempt | Another try after a job throws an exception. This job allows 3 attempts. |
| Failed job | A job that exhausted its attempts. Laravel records it in `failed_jobs`. |

## 6. Where to look in the source code

- `routes/web.php` — defines the page, submit, and retry URLs.
- `app/Http/Controllers/QueueTaskController.php` — validates the form, saves the task, and dispatches the job.
- `app/Jobs/ProcessQueueTask.php` — the queued work. Read `handle()` first, then `failed()`.
- `app/Models/QueueTask.php` — represents a row in `queue_tasks`.
- `database/migrations/*create_jobs_table.php` — creates Laravel's queue, batch, and failed-job tables.
- `database/migrations/*create_queue_tasks_table.php` — creates the application's task table.
- `config/queue.php` — tells Laravel how to store and process jobs.
- `.env` — selects `QUEUE_CONNECTION=database`.
- `resources/views/queue-demo/index.blade.php` — the small browser interface.

## 7. Useful commands

```bash
# Run a worker (verbose output)
php artisan queue:work -v

# Run a worker with explicit attempt limit
php artisan queue:work database --tries=3 -v

# List failed jobs
php artisan queue:failed

# Retry every failed queue record
php artisan queue:retry all

# Delete all failed queue records
php artisan queue:flush

# Clear cached configuration if you changed .env
php artisan optimize:clear

# Run migrations
php artisan migrate

# Roll back the latest migration batch
php artisan migrate:rollback
```

## 8. If you prefer MySQL

Create a database named `laravel_queue_learning`, then change the database section in `.env` to:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravel_queue_learning
DB_USERNAME=root
DB_PASSWORD=
```

Keep `QUEUE_CONNECTION=database`. Then run:

```bash
php artisan optimize:clear
php artisan migrate
```

Make sure PHP's `pdo_mysql` extension is enabled.

## 9. Common beginner issues

**The task stays `queued`.** The worker is not running, or the app is using a different database/configuration. Start `php artisan queue:work -v`, check `QUEUE_CONNECTION=database`, then run `php artisan optimize:clear`.

**The job runs immediately when I submit the form.** Check that `.env` says `QUEUE_CONNECTION=database`, not `sync`.

**SQLite driver not found.** Enable `extension=pdo_sqlite` in the active `php.ini`, restart the terminal, and check `php -m` for `pdo_sqlite` and `sqlite3`.

**I changed job code but the worker still runs old code.** Queue workers are long-running processes. Stop the worker with `Ctrl + C` and start `php artisan queue:work -v` again.

**The job failed.** Inspect the error shown on the page and run `php artisan queue:failed`. For this learning project, the checkbox intentionally causes a failure.

---

This is a learning project, not a production queue setup. In production, workers are normally supervised by a process manager and queue monitoring, retry policies, timeouts, and deployment restarts need deliberate configuration.
