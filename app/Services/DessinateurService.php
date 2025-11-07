<?php

namespace App\Services;
use App\Models\Dessinateur;
use Illuminate\Database\QueryException;
use App\Exceptions\UserException;

class DessinateurService
{
    public static function getListDessinateur()
    {
        try {
            $liste = Dessinateur::all();
            return $liste;
        } catch (QueryException $exception) {
            $userMessage = "Impossible de trouver les dessinateurs";
            throw new UserException($userMessage, $exception->getMessage(), $exception->getCode());
        }
    }
}
