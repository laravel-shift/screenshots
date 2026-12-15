<?php

namespace App\Console\Commands;

use App\Models\Shift;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Process;

class PullScreenshots extends Command
{
    protected $signature = 'screenshot:pull
        {shifts?* : SKUs of the Shifts to copy, all by default}
        {--branch= : Use the latest build of this branch}
        {--run= : Use this workflow run ID}
        {--to=../laravelshift.com/public/images/shifts : Folder to copy the screenshots to}';

    protected $description = 'Download the screenshots from the latest successful build and copy them into the site';

    public function handle(): int
    {
        $destination = str_starts_with($this->option('to'), '/') ? $this->option('to') : base_path($this->option('to'));

        if (! File::isDirectory($destination)) {
            $this->error('Folder not found: '.$destination);

            return self::FAILURE;
        }

        $run = $this->option('run') ?? $this->latestRun();

        if (is_null($run)) {
            $this->error('No successful build found.');

            return self::FAILURE;
        }

        $download = storage_path('app/screenshots-'.$run);
        File::deleteDirectory($download);

        $this->line('Downloading screenshots from run '.$run);
        $result = Process::run(['gh', 'run', 'download', $run, '--name', 'screenshots', '--dir', $download]);

        if ($result->failed()) {
            $this->error(trim($result->errorOutput()));

            return self::FAILURE;
        }

        $files = collect(File::files($download))
            ->filter(fn ($file) => $file->getExtension() === 'webp')
            ->keyBy(fn ($file) => $file->getFilenameWithoutExtension());

        if ($this->argument('shifts')) {
            $slugs = Shift::whereIn('sku', $this->argument('shifts'))->pluck('slug');
            $files = $files->only($slugs);

            foreach ($slugs->diff($files->keys()) as $slug) {
                $this->warn('Missing from build: '.$slug.'.webp');
            }
        }

        foreach ($files as $file) {
            $target = $destination.'/'.$file->getFilename();
            $this->line((File::exists($target) ? 'Updated: ' : 'Added: ').$file->getFilename());
            File::copy($file->getPathname(), $target);
        }

        File::deleteDirectory($download);

        return self::SUCCESS;
    }

    private function latestRun(): ?string
    {
        $command = ['gh', 'run', 'list', '--workflow', 'build.yml', '--status', 'success', '--limit', '1', '--json', 'databaseId', '--jq', '.[0].databaseId'];

        if ($this->option('branch')) {
            array_push($command, '--branch', $this->option('branch'));
        }

        $id = trim(Process::run($command)->throw()->output());

        return $id === '' ? null : $id;
    }
}
