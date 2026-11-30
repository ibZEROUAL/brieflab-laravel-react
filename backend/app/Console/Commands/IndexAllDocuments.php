<?php

namespace App\Console\Commands;

use App\Enums\IndexStatus;
use App\Jobs\IndexDocumentJob;
use App\Models\Document;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('brieflab:index-all')]
#[Description('Indexer tous les documents')]
class IndexAllDocuments extends Command
{
    /**
     * Execute the console command.
     */
    public function handle() : void
    {
        $docs = Document::query()->get();

        foreach ($docs as $doc){
            if ($doc->index_status != IndexStatus::Pending){
                $doc->update(['index_status'=>IndexStatus::Pending]);
                IndexDocumentJob::dispatch($doc->id);
            }
        }

    }
}
