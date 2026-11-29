<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MaintenanceRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'category',
        'urgency',
        'description',
        'image_path',
        'status',        // Ensure karein yeh add ho
        'admin_remarks', // Ensure karein yeh add ho
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}