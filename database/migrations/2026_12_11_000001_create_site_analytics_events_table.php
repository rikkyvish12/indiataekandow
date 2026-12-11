<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSiteAnalyticsEventsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (Schema::hasTable('site_analytics_events')) {
            return;
        }

        Schema::create('site_analytics_events', function (Blueprint $table) {
            $table->id();
            $table->string('event_type', 40)->index(); // page_view, file_download, uid_registration_click, outbound_click, contact_submit
            $table->string('session_id', 100)->nullable()->index();
            $table->string('visitor_hash', 64)->nullable()->index();
            $table->string('page_path', 255)->default('/')->index();
            $table->string('page_title', 255)->nullable();
            $table->string('target_url', 500)->nullable();
            $table->string('target_label', 255)->nullable();
            $table->string('referrer', 500)->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->string('country', 100)->nullable()->index();
            $table->string('region', 100)->nullable();
            $table->string('city', 100)->nullable();
            $table->string('device_type', 30)->nullable()->index();
            $table->string('browser', 60)->nullable();
            $table->string('os', 60)->nullable();
            $table->string('user_agent', 500)->nullable();
            $table->timestamp('created_at')->useCurrent()->index();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('site_analytics_events');
    }
}
