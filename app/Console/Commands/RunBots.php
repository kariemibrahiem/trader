<?php

namespace App\Console\Commands;

use App\Models\Bot;
use Illuminate\Console\Command;

class RunBots extends Command
{
    public function __construct( protected Bot $bot)
    {
        parent::__construct();
    }
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'run:bots';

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
            switch ($bot->strategy) {
                case \App\Enums\StrategyEnum::GRID->value:
                    $strategyClass = \App\Services\Strategies\GridStrategy::class;
                    break;
                case \App\Enums\StrategyEnum::DCA->value:
                    $strategyClass = \App\Services\Strategies\DCAStrategy::class;
                    break;
                default:
                    $strategyClass = \App\Services\Strategies\DCAStrategy::class;
            }

            $service = new \App\Services\Strategies\TradingService(app($strategyClass));

            $result = $service->run($bot);

            \Log::info("Bot ID {$bot->id} executed with result: " . json_encode($result));
        }

        return Command::SUCCESS;
    }
}
