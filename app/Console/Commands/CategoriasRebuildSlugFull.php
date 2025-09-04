<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Categoria;
use Illuminate\Support\Str;

class CategoriasRebuildSlugFull extends Command
{
    protected $signature = 'categorias:rebuild-slugfull {--fix-slug=}';
    protected $description = 'Recalcula slug_full para todas las categorías.';

    public function handle(): int
    {
        $this->info('Recalculando slug_full…');

        Categoria::orderBy('id')->chunkById(200, function ($cats) {
            foreach ($cats as $c) {
                $c->slug = $c->slug ?: Str::slug($c->nombre);
                $c->slug_full = Categoria::buildSlugFullRaw($c->slug, $c->parent_id);
                $c->saveQuietly();
            }
        });

        $this->info('OK. slug_full actualizado.');
        return Command::SUCCESS;
    }
}

