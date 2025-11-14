<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $guarded=['id']; 

    use HasFactory;

 public function users(){
    return $this->belongsToMany(User::class, 'user_books', 'books_id', 'user_id');
}


    public function category()
{
    return $this->belongsTo(Category::class);
}

}
