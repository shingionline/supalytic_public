<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    protected $commands = [];

    protected function schedule(Schedule $schedule)
    {
        $schedule->command('subscription:charge')->monthlyOn(1, '10:00');
        $schedule->command('subscription:charge')->monthlyOn(7, '10:00');
        $schedule->command('subscription:charge')->monthlyOn(14, '10:00');
        $schedule->command('db:backup')->everyThreeHours();
        $schedule->command('check:trial')->dailyAt('01:00');
        $schedule->command('visitors 5 4')->hourly();
        $schedule->command('country')->hourly();
        $schedule->command('check:tracking')->dailyAt('08:00');
        $schedule->command('marketing 2')->dailyAt('06:00');
        $schedule->command('marketing 2')->dailyAt('08:00');
        $schedule->command('marketing 2')->dailyAt('10:00');
        // $schedule->command('blog')->dailyAt('10:00');
        // $schedule->command('cleanup:releases')->weeklyOn(7, '20:00');
        // $schedule->command('horizon:snapshot')->everyFiveMinutes();
        // $schedule->command('update:registered')->everyThirtyMinutes();
    }

    protected function commands()
    {
        $this->load(__DIR__.'/Commands');
        require base_path('routes/console.php');
    }
}
