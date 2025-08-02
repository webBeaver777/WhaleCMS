<?php

namespace App\Console\Commands;

use App\Models\VideoTestimonial;
use Illuminate\Console\Command;

class ChangeVideoTestimonialCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:change-video-testimonial-command';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $videoTestimonials = VideoTestimonial::all();

        foreach ($videoTestimonials as $videoTestimonial) {
            $image_desktop = $videoTestimonial->image_desktop;
            $image_mobile = $videoTestimonial->image_mobile;

            $image_desktop = str_replace('digitaloceanspaces.com', 'cdn.digitaloceanspaces.com', $image_desktop);
            $image_mobile = str_replace('digitaloceanspaces.com', 'cdn.digitaloceanspaces.com', $image_mobile);

            $videoTestimonial->image_desktop = $image_desktop;
            $videoTestimonial->image_mobile = $image_mobile;
            $videoTestimonial->save();
        }
    }
}
