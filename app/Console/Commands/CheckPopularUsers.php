<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Models\UserInteraction;
use Illuminate\Support\Facades\Mail;
use App\Mail\PopularUserNotifier;
use Illuminate\Support\Facades\Log;

class CheckPopularUsers extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:check-popular-users';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Checks for users who have been liked by more than 50 unique users and notifies the admin.';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Checking for popular users...');

        $popularUsers = User::whereHas('likedBy', function ($query) {
            $query->select('swiped_id')
                ->groupBy('swiped_id')
                ->havingRaw('COUNT(DISTINCT swiper_id) > 50');
        })->get();

        if ($popularUsers->isEmpty()) {
            $this->info('No popular users found.');
            return Command::SUCCESS;
        }

        $adminEmail = config('mail.admin_email') ?? env('ADMIN_EMAIL', 'admin@example.com');

        if (!filter_var($adminEmail, FILTER_VALIDATE_EMAIL)) {
            $this->error('Admin email address is not configured or invalid. Please set ADMIN_EMAIL in your .env file.');
            return Command::FAILURE;
        }

        foreach ($popularUsers as $user) {
            $likeCount = $user->likedBy()->distinct('swiper_id')->count();
            Mail::to($adminEmail)->send(new PopularUserNotifier($user, $likeCount));
            $this->info("Admin notified about popular user: {$user->name} with {$likeCount} likes.");
        }

        $this->info('Popular user check completed.');
        return Command::SUCCESS;
    }
}
