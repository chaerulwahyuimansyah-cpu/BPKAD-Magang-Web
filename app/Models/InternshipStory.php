<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InternshipStory extends Model
{
    protected $fillable = ['student_name', 'institution', 'quote', 'product_name', 'product_description', 'team_photo_path'];
}
