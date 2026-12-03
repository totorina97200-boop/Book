<?php

namespace App\Models;

use App\Models\Borrow;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Book extends Model
{
    //titre , auteur , date de publication , isbn ,
    protected $fillable = [
        'title',
        'author',
        'publication_date',
        'isbn',
    ];
    //un livre peut avoir plusieurs emprunts
    public function borrows():HasMany
    {
        return $this->hasMany(Borrow::class); }  

}
