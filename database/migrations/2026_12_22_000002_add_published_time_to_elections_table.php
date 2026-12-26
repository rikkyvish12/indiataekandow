<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPublishedTimeToElectionsTable extends Migration
{
    public function up()
    {
        if (Schema::hasTable('elections') && !Schema::hasColumn('elections', 'published_time')) {
            Schema::table('elections', function (Blueprint $table) {
                $table->string('published_time', 20)->nullable()->after('published_date');
            });
        }
    }

    public function down()
    {
        if (Schema::hasTable('elections') && Schema::hasColumn('elections', 'published_time')) {
            Schema::table('elections', function (Blueprint $table) {
                $table->dropColumn('published_time');
            });
        }
    }
}
