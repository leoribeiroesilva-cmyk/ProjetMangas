<?php

namespace App\Services;

use App\Models\Genre;
use Illuminate\Database\QueryException;
use App\Exceptions\UserException;

class GenreService
{
    public static function getListGenres(){
        try {
            $liste = Genre::all();
            return $liste;
        } catch (QueryException $exception) {
            $userMessage = "Impossible de trouver les genres";
            throw new UserException($userMessage,$exception->getMessage(),$exception->getCode());
        }
    }
}
