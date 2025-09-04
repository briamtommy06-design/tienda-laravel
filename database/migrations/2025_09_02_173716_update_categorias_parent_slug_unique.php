<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1) Quitar (si existiera) el índice único solo en slug
        $oldUnique = 'categorias_slug_unique'; // <- cambia si tu índice se llama distinto
        $hasOld = DB::table('information_schema.statistics')
            ->whereRaw('table_schema = DATABASE()')
            ->where('table_name', 'categorias')
            ->where('index_name', $oldUnique)
            ->exists();

        if ($hasOld) {
            Schema::table('categorias', function (Blueprint $table) use ($oldUnique) {
                $table->dropUnique($oldUnique);
            });
        }

        // 2) Asegurar un índice normal en parent_id (por performance)
        $parentIdx = 'categorias_parent_id_index';
        $hasParentIdx = DB::table('information_schema.statistics')
            ->whereRaw('table_schema = DATABASE()')
            ->where('table_name', 'categorias')
            ->where('index_name', $parentIdx)
            ->exists();

        if (!$hasParentIdx) {
            Schema::table('categorias', function (Blueprint $table) use ($parentIdx) {
                $table->index('parent_id', $parentIdx);
            });
        }

        // 3) Crear el UNIQUE compuesto (parent_id, slug) si no existe
        $newUnique = 'categorias_parent_slug_unique';
        $hasNew = DB::table('information_schema.statistics')
            ->whereRaw('table_schema = DATABASE()')
            ->where('table_name', 'categorias')
            ->where('index_name', $newUnique)
            ->exists();

        if (!$hasNew) {
            Schema::table('categorias', function (Blueprint $table) use ($newUnique) {
                $table->unique(['parent_id', 'slug'], $newUnique);
            });
        }
    }

    public function down(): void
    {
        $newUnique = 'categorias_parent_slug_unique';
        $parentIdx = 'categorias_parent_id_index';
        $oldUnique = 'categorias_slug_unique'; // <- pon el mismo que quitaste en up()

        // quitar el unique compuesto
        $hasNew = DB::table('information_schema.statistics')
            ->whereRaw('table_schema = DATABASE()')
            ->where('table_name', 'categorias')
            ->where('index_name', $newUnique)
            ->exists();

        if ($hasNew) {
            Schema::table('categorias', function (Blueprint $table) use ($newUnique) {
                $table->dropUnique($newUnique);
            });
        }

        // restaurar unique simple en slug (opcional)
        $hasOld = DB::table('information_schema.statistics')
            ->whereRaw('table_schema = DATABASE()')
            ->where('table_name', 'categorias')
            ->where('index_name', $oldUnique)
            ->exists();

        if (!$hasOld) {
            Schema::table('categorias', function (Blueprint $table) use ($oldUnique) {
                $table->unique('slug', $oldUnique);
            });
        }

        // (opcional) quitar el index en parent_id
        $hasParentIdx = DB::table('information_schema.statistics')
            ->whereRaw('table_schema = DATABASE()')
            ->where('table_name', 'categorias')
            ->where('index_name', $parentIdx)
            ->exists();

        if ($hasParentIdx) {
            Schema::table('categorias', function (Blueprint $table) use ($parentIdx) {
                $table->dropIndex($parentIdx);
            });
        }
    }
};
