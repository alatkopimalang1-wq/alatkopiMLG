<?php

namespace App\Console\Commands;

use App\Models\StockDocument;
use Illuminate\Console\Command;

class PostPendingStockDocumentsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'stock:post-pending';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Post all pending posted stock documents that have not had their stock applied';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $documents = StockDocument::where('status', StockDocument::STATUS_POSTED)
            ->whereNull('posted_at')
            ->orderBy('id')
            ->get();

        if ($documents->isEmpty()) {
            $this->info('No pending stock documents found.');
            return self::SUCCESS;
        }

        $this->info("Found {$documents->count()} pending stock document(s). Processing...");

        foreach ($documents as $doc) {
            $doc->postStock();
            $this->line(" - Processed document #{$doc->document_number} ({$doc->type}, Total Qty: {$doc->total_qty})");
        }

        $this->info('All pending stock documents have been successfully posted and applied to inventory stock.');

        return self::SUCCESS;
    }
}
