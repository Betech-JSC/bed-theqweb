<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MediaFile extends Model
{
    use HasFactory;

    protected $fillable = [
        'folder_id',
        'name',
        'path',
        'mime_type',
        'size',
        'content_base64',
    ];

    // Ẩn dữ liệu ảnh thô khỏi JSON API để danh sách thư viện ảnh tải nhẹ
    protected $hidden = [
        'content_base64',
    ];

    public function folder()
    {
        return $this->belongsTo(MediaFolder::class, 'folder_id');
    }
}
