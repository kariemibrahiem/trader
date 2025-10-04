<?php

namespace App\Console\Commands;

use App\Models\Bot;
use App\Models\Notification;
use Illuminate\Console\Command;

class BotNotification extends Command
{
    public function __construct( protected Bot $bot , protected Notification $notification)
    {
        parent::__construct();
    }
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:bot-notification';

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
        $bots = $this->bot->where('status', 1)->get();
        foreach ($bots as $bot) {
            $this->notification->create([
                'user_id' => $bot->user_id,
                'title' => "Bot ID {$bot->id} Notification",
                'message' => "Your bot with ID {$bot->id} is running.",
                'type' => 'info',
                'is_read' => false,
            ]);
            \Log::info("Checked bot ID {$bot->id} for notifications.");
        }

        return Command::SUCCESS;
    }
}
