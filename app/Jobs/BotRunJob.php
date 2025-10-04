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

    protected Bot $bot;

    /**
     * Create a new job instance.
     */
    public function __construct(Bot $bot)
    {
        $this->bot = $bot;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        if (!$this->bot || $this->bot->status != 1) {
            Log::warning("Bot {$this->bot->id} not found or inactive.");
            return;
        }

        $strategyClass = match ($this->bot->strategy) {
            StrategyEnum::GRID->value => GridStrategy::class,
            StrategyEnum::DCA->value  => DCAStrategy::class,
            default => DCAStrategy::class,
        };

        $service = new TradingService(app($strategyClass));
        $service->run($this->bot);

        Log::info("Bot {$this->bot->id} executed successfully via Job.");
    }
}
