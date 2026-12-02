<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Stored file paths used to start with "public/" (e.g. "public/medies/x.jpg"),
 * which only worked when the site was served from the project root. Paths are
 * now relative to the public/ folder so asset() works on local and live.
 */
return new class extends Migration
{
    private array $columns = [
        'media'    => ['file_url'],
        'generals' => ['logo', 'favicon', 'banner'],
    ];

    public function up(): void
    {
        $this->each(function (string $table, string $column) {
            DB::table($table)
                ->where($column, 'like', 'public/%')
                ->update([$column => DB::raw("SUBSTRING(`$column`, 8)")]);
        });
    }

    public function down(): void
    {
        $this->each(function (string $table, string $column) {
            DB::table($table)
                ->where($column, 'like', 'medies/%')
                ->update([$column => DB::raw("CONCAT('public/', `$column`)")]);
        });
    }

    private function each(callable $callback): void
    {
        foreach ($this->columns as $table => $columns) {
            foreach ($columns as $column) {
                if (Schema::hasColumn($table, $column)) {
                    $callback($table, $column);
                }
            }
        }
    }
};
