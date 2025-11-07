<?php

namespace App\Services;
use App\Models\Scenariste;
use Illuminate\Database\QueryException;
use App\Exceptions\UserException;
class ScenaristeService
{
    public static function getListScenariste(){
        try {
            $liste = Scenariste::all();
            return $liste;
        }catch (QueryException $exception){
            $userMessage = "Impossible de rechercher les scenaristes";
            throw new UserException($userMessage, $exception->getMessage(), $exception->getCode());
        }
    }
}
