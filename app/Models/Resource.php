<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Resource extends Model
{
    use HasFactory;

    protected $perPage = 20;

    protected $fillable = ['resource', 'resource_url', 'description', 'status', 'created_by'];
}
