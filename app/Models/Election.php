<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class Election extends Model
{
    protected $table = 'elections';

    protected $fillable = [
        'term',
        'category',
        'title',
        'published_date',
        'published_time',
        'description',
        'document_file',
        'display_order',
        'is_active',
    ];

    protected $casts = [
        'published_date' => 'date',
        'is_active'      => 'boolean',
        'display_order'  => 'integer',
    ];

    protected static $tableChecked = false;

    public static function categories(): array
    {
        return [
            'Election Notice',
            'Election Schedule',
            'Electoral College',
            'Nomination Form',
            'Returning Officer',
            'Scrutiny & Candidates List',
            'Results & Orders',
            'General Document',
        ];
    }

    public function getFormattedPublishedDateAttribute(): ?string
    {
        return $this->published_date ? $this->published_date->format('d M Y') : null;
    }

    public function getFormattedPublishedTimeAttribute(): ?string
    {
        if (empty($this->published_time)) {
            return null;
        }

        try {
            return \Carbon\Carbon::parse($this->published_time)->format('g:i A');
        } catch (\Throwable $e) {
            return trim((string) $this->published_time);
        }
    }

    public function getFormattedPublishedAtAttribute(): ?string
    {
        $parts = array_filter([
            $this->formatted_published_time,
            $this->formatted_published_date,
        ]);

        return $parts ? implode(', ', $parts) : null;
    }

    public function publishedTimeForInput(): ?string
    {
        if (empty($this->published_time)) {
            return null;
        }

        try {
            return \Carbon\Carbon::parse($this->published_time)->format('H:i');
        } catch (\Throwable $e) {
            return null;
        }
    }

    /**
     * Auto-create table and columns safely if migration hasn't been executed manually yet.
     */
    public static function ensureTableExists(): bool
    {
        if (self::$tableChecked) {
            return true;
        }

        try {
            if (!Schema::hasTable('elections')) {
                Schema::create('elections', function (Blueprint $table) {
                    $table->id();
                    $table->string('term', 50)->default('2027 - 2031')->index();
                    $table->string('category', 80)->default('Election Notice');
                    $table->string('title', 255);
                    $table->date('published_date')->nullable();
                    $table->string('published_time', 20)->nullable();
                    $table->longText('description')->nullable();
                    $table->string('document_file', 500)->nullable();
                    $table->integer('display_order')->default(1);
                    $table->boolean('is_active')->default(true)->index();
                    $table->timestamps();
                });
            } elseif (!Schema::hasColumn('elections', 'published_time')) {
                Schema::table('elections', function (Blueprint $table) {
                    $table->string('published_time', 20)->nullable()->after('published_date');
                });
            }
            self::$tableChecked = true;
            return true;
        } catch (\Throwable $e) {
            return false;
        }
    }
}
