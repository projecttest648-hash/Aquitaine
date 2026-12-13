<?php

namespace App\Console\Commands;

use App\Models\Product;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('products:archive-expired')]
#[Description('Move expired products to the product archive')]
class ArchiveExpiredProducts extends Command
{
    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $archivedCount = Product::archiveExpired();

        $this->info("Archived {$archivedCount} expired product(s).");

        return self::SUCCESS;
    }
}
