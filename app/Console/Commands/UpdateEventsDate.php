<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use App\Models\Post;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class UpdateEventsDate extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:update-events-date {--rollback}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update events dates';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $postListWithEmptyDates = Post::whereNull('date_event')->get();

        DB::beginTransaction();

        foreach($postListWithEmptyDates as $post) {
            $randomBetween = Carbon::today()->subDays(rand(10, 120));

            $post->update([
                'date_event' => $randomBetween->format('Y-m-d'),
            ]);
        }

        if (!$this->option('rollback')) {
            DB::commit();
        } else {
            DB::rollBack();
        }

        $this->info("{$postListWithEmptyDates->count()} item(s) updated successfully!");
    }
}
