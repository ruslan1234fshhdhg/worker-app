<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $table='projects';
    protected $guarded=false;


    public function workers()
    {

        return $this->belongsToMany(Worker::class);
    }
}
