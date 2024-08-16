<?php

namespace App\Console\Commands;

use App\Repositories\JournalistRepository;
use App\Services\JournalistService;
use Illuminate\Console\Command;
use Exception;

class JournalistCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'journalists:run';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Run the journalists synchronization process';

    /**
     * The JournalistRepository instance.
     *
     * @var JournalistRepository
     */
    protected $journalistRepository;

    /**
     * The JournalistService instance.
     *
     * @var JournalistService
     */
    protected $journalistService;

    /**
     * Create a new command instance.
     *
     * @param JournalistRepository $journalistRepository
     * @param JournalistService $journalistService
     */
    public function __construct(JournalistRepository $journalistRepository, JournalistService $journalistService)
    {
        parent::__construct();
        $this->journalistRepository = $journalistRepository;
        $this->journalistService = $journalistService;
    }

    /**
     * Execute the console command.
     */
    public function handle()
    {
        try {
            $journalists = $this->journalistRepository->getAll();
            // Process the journalists as needed, for example:
            foreach ($journalists as $journalist) {
                if (!$journalist->is_active) {
                    $this->comment('<fg=yellow>' . $journalist->name . ' is not active.</>');
                    continue;
                }
                // Perform some operation with each journalist
                $this->comment('<fg=green>' . $journalist->name . ' started </>');

                $this->comment('<fg=blue>'.$journalist->name . '</>:<fg=white> RSS Feed Reading: ' . $journalist->rss.'</>');
                $this->journalistService->rssFeeder($journalist->name, $this);

                $this->comment('<fg=blue>' . $journalist->name . '</>:<fg=white> HTML process started</>');
                $this->journalistService->htmlFeeder($journalist->id, $this);

                $this->comment('<fg=blue>' . $journalist->name . '</>: <fg=white>Plaintext process started</>');
                $this->journalistService->plainTextFeeder($journalist->id, $this);

                $this->comment('<fg=blue>' . $journalist->name . '</>: <fg=white>GPT process started</>');
                $this->journalistService->gptFeeder($this);

                $this->comment('<fg=blue>' . $journalist->name . '</>:<fg=white> Meta4 process started</>');
                $this->journalistService->wpFeeder($this);

                //FEATURE
                //$this->comment('<fg=blue>' . $journalist->name . '</>:<fg=white> Social process started</>');
                //$this->comment('<fg=blue>' . $journalist->name . '</>:<fg=white> Facebook process started</>');
                //$this->journalistService->fbFeeder($this);

                $this->comment('<fg=green>' . $journalist->name . ' ended </>');
            }
        } catch (Exception $e) {
            $this->comment('An error occurred: ' . $e->getMessage());
        }
    }
}
