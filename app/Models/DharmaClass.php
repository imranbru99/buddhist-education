<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DharmaClass extends Model
{
    protected $table = 'dharma_classes';

    protected $fillable = ['class_name', 'text_name', 'teacher_name', 'taught_on', 'overnight_question', 'ready', 'plan'];

    protected $casts = ['taught_on' => 'date', 'ready' => 'boolean'];
}
