<?php

use Carbon\Carbon;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class () extends Migration {
    // 2026-12-29 19:43 に、アプリの時計を世界の基準(UTC)から日本時間に変えた。
    // それより前に保存した記事とコメントは9時間前の時刻なので、9時間進める。
    public function up(): void
    {
        foreach (['posts', 'comments'] as $table) {
            foreach (['created_at', 'updated_at'] as $column) {
                $rows = DB::table($table)->where($column, '<', '2026-12-29 12:00:00')->get(['id', $column]);

                foreach ($rows as $row) {
                    DB::table($table)->where('id', $row->id)->update([
                        $column => Carbon::parse($row->$column)->addHours(9),
                    ]);
                }
            }
        }
    }

    // どの行を進めたか後から分からないので、自動では戻さない
    public function down(): void
    {
    }
};
