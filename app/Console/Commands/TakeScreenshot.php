<?php

namespace App\Console\Commands;

use App\Models\Shift;
use Illuminate\Console\Command;
use Spatie\Browsershot\Browsershot;

class TakeScreenshot extends Command
{
    protected $signature = 'screenshot {shift?}';

    protected $description = 'Take screenshot of the given Shift or all Shifts';

    public function handle(): int
    {
        $shifts = is_null($this->argument('shift')) ? Shift::all()
            : [Shift::where('sku', $this->argument('shift'))->firstOrFail()];

        foreach ($shifts as $shift) {
            $filename = $shift->slug.'.webp';
            $this->line('Generating: '.$filename);

            $html = view('shift.show', ['shift' => $shift])->render();

            Browsershot::html($html)
                ->windowSize(1200, 628)
                ->deviceScaleFactor(2)
                ->setScreenshotType('webp', 70)
                ->save(public_path('images/screenshots/'.$filename));
        }

        return 0;
    }
}
