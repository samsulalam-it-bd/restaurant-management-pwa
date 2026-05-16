<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AdminNotification extends Model
{
    use SoftDeletes; // ✅ LOW-03 FIX: Soft deletes — notifications are archived not permanently deleted
    protected $fillable = [
        'type',
        'title',
        'message',
        'link',
        'is_read',
        'data'
    ];

    protected $casts = [
        'is_read' => 'boolean',
        'data' => 'array'
    ];

    /**
     * Helper to create a notification
     */
    public static function log($type, $title, $message = null, $link = null, $data = null)
    {
        return self::create([
            'type' => $type,
            'title' => $title,
            'message' => $message,
            'link' => $link,
            'data' => $data,
            'is_read' => false
        ]);
    }
}
