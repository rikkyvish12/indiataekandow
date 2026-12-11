<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class SiteAnalyticsEvent extends Model
{
    protected $table = 'site_analytics_events';

    public $timestamps = false;

    protected $fillable = [
        'event_type',
        'session_id',
        'visitor_hash',
        'page_path',
        'page_title',
        'target_url',
        'target_label',
        'referrer',
        'ip_address',
        'country',
        'region',
        'city',
        'device_type',
        'browser',
        'os',
        'user_agent',
        'created_at',
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    protected static $tableChecked = false;

    /**
     * Safely ensure the analytics table exists so tracking & dashboard work immediately
     * even before `php artisan migrate` is manually executed.
     */
    public static function ensureTableExists(): bool
    {
        if (self::$tableChecked) {
            return true;
        }

        try {
            if (!Schema::hasTable('site_analytics_events')) {
                Schema::create('site_analytics_events', function (Blueprint $table) {
                    $table->id();
                    $table->string('event_type', 40)->index();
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
            self::$tableChecked = true;
            return true;
        } catch (\Throwable $e) {
            return false;
        }
    }
}
