<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * The app timezone moved from UTC to Asia/Riyadh (UTC+3, no DST). Timestamps
 * are stored as wall-clock values in the app timezone, so every existing
 * value is shifted forward by 3 hours to keep meaning the same moment.
 */
return new class extends Migration
{
    private const HOURS = 3;

    public function up(): void
    {
        $this->shift(self::HOURS);
    }

    public function down(): void
    {
        $this->shift(-self::HOURS);
    }

    private function shift(int $hours): void
    {
        $driver = DB::connection()->getDriverName();

        foreach (Schema::getTables() as $table) {
            if ($table['name'] === 'migrations') {
                continue;
            }

            $columns = collect(Schema::getColumns($table['name']))
                ->filter(fn (array $column) => in_array(strtolower($column['type_name']), ['datetime', 'timestamp', 'timestamptz'], true))
                ->pluck('name');

            foreach ($columns as $column) {
                $wrapped = DB::getQueryGrammar()->wrap($column);

                $expression = match ($driver) {
                    'sqlite' => "datetime({$wrapped}, '".sprintf('%+d', $hours)." hours')",
                    'pgsql' => "{$wrapped} + interval '{$hours} hours'",
                    default => "DATE_ADD({$wrapped}, INTERVAL {$hours} HOUR)", // mysql / mariadb
                };

                DB::table($table['name'])->whereNotNull($column)->update([$column => DB::raw($expression)]);
            }
        }
    }
};
