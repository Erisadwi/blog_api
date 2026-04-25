<?php
namespace App\Models;
Use Illuminate\Database\Eloquent\Model;

Class Post extends Model
{
    protected $table = 'posts';
    protected $fillable = ['title', 'content'];
}