<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DocumentScan extends Model
{
    protected $fillable = [
        'ip_address',
        'language',
        'doc_type',
        'summary',
        'status',
        'processing_ms',
    ];
}