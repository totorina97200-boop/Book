<?php

namespace App\Models;

use App\Models\Book;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Borrow extends Model
{
    //un emprunt a une date d'emprunt, une date de retour et un utilisateur qui l'a emprunté
    protected $fillable = [
        'borrow_date',              
        'return_date',
        'user_id',
        'book_id',
    ];  

    //liaison entre l'emprunt et l'utilisateur
    public function user():BelongsTo
    {   
        return $this->belongsTo(User::class);
    }   
    //liaison entre l'emprunt et le livre
    public function book():BelongsTo
    {   
        return $this->belongsTo(Book::class);
    }   

}
