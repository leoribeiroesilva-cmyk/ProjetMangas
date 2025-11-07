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
    public static function getGenre($id_genre){
        try {
            $genre = Genre::query()->find($id_genre);
            return $genre;

        } catch (QueryException $exception) {
            $userMessage = "Impossible de trouver le genres";
            throw new UserException($userMessage,$exception->getMessage(),$exception->getCode());
        }
    }
}
