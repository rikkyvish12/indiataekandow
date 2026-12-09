<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class FixGovernanceStructureSpelling extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (Schema::hasTable('governances')) {
            DB::table('governances')
                ->where('name', 'like', '%STRUCRURE%')
                ->orWhere('designation', 'like', '%STRUCRURE%')
                ->get()
                ->each(function ($row) {
                    DB::table('governances')
                        ->where('id', $row->id)
                        ->update([
                            'name' => str_ireplace('STRUCRURE', 'STRUCTURE', $row->name),
                            'designation' => str_ireplace('STRUCRURE', 'STRUCTURE', $row->designation),
                        ]);
                });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Spelling fix is intentionally not reverted.
    }
}
