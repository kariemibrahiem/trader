<?php

namespace App\Jobs;

use App\Enums\StrategyEnum;
use App\Models\Bot;
use App\Services\Strategies\DCAStrategy;
use App\Services\Strategies\GridStrategy;
use App\Services\Strategies\TradingService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class BotRunJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected int $botId;

    /**
     * Create a new job instance.
     */
    public function __construct(int $botId)
    {
        $this->botId = $botId;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $bot = Bot::find($this->botId);

        if (!$bot || $bot->status != 1) {
            Log::warning("Bot {$this->botId} not found or inactive.");
            return;
        }

        $strategyClass = match ($bot->strategy) {
            StrategyEnum::GRID->value => GridStrategy::class,
            StrategyEnum::DCA->value => DCAStrategy::class,
            default => DCAStrategy::class,
        };

        $service = new TradingService(app($strategyClass));
        $service->run($bot);

        Log::info("Bot {$bot->id} executed successfully via Job.");
    }
}
