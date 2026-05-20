<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // These tables are only needed when using the "database" queue driver.
        // This project uses sync queues for simplicity, so we remove them.
        Schema::dropIfExists('failed_jobs');
        Schema::dropIfExists('job_batches');
        Schema::dropIfExists('jobs');
    }

    public function down(): void
    {
        // We intentionally do not recreate these tables.
        // If you later switch to database queues, regenerate them via:
        // php artisan queue:table
        // php artisan queue:batches-table
        // php artisan queue:failed-table
    }
};

