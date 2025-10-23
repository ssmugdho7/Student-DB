<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
        use HasFactory;

        protected $fillable = [
                'project_name',
                'description',
                'languagess',
                'github_repo',
                'project_image',
                'user_id'
        ];

        protected $casts = [
                'languagess' => 'array',
        ];

        public function user()
        {
                return $this->belongsTo(User::class);
        }

}
