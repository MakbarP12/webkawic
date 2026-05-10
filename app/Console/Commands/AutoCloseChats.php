<?php

namespace App\Console\Commands;

use App\Models\Chat;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class AutoCloseChats extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'chats:auto-close {--hours=3 : Hours of inactivity before auto-closing}';

    /**
     * The console command description.
     */
    protected $description = 'Automatically delete chat messages with no activity for specified hours to save server space';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $hours = (int) $this->option('hours');
        $threshold = now()->subHours($hours);

        // Find users whose last chat message is older than threshold
        $usersToClean = User::whereHas('chats')
            ->get()
            ->filter(function (User $user) use ($threshold) {
                $lastMessage = Chat::where('user_id', $user->id)
                    ->orderBy('created_at', 'desc')
                    ->first();

                return $lastMessage && $lastMessage->created_at->lt($threshold);
            });

        $totalDeleted = 0;

        foreach ($usersToClean as $user) {
            $deleted = Chat::where('user_id', $user->id)->delete();
            $totalDeleted += $deleted;
        }

        $this->info("Cleaned up {$usersToClean->count()} inactive chat(s), {$totalDeleted} messages deleted.");

        return Command::SUCCESS;
    }
}
