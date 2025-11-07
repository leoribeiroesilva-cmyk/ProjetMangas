<?php

namespace App\Services;

use App\Models\Manga;
use Exception;
use Illuminate\Database\QueryException;
use App\Exceptions\UserException;

class MangaService
{
    public function getListMangas()
    {
        try{
            $liste = Manga::query()
                ->select('manga.*', 'genre.lib_genre', 'dessinateur.nom_dessinateur', 'scenariste.nom_scenariste')
                ->join('genre', 'genre.id_genre', '=', 'manga.id_genre')
                ->join('dessinateur',  'dessinateur.id_dessinateur', '=', 'manga.id_dessinateur')
                ->join('scenariste', 'scenariste.id_scenariste', '=', 'manga.id_scenariste')
                ->get();
            return $liste;
        }catch (QueryException $exception){
            $userMessage = "Impossible d'accéder à la base de données.";
            throw new UserException($userMessage, $exception->getMessage(), $exception->getCode());
        }
    }
    public function getListMangasByGenre($genre){
        try{
            $liste = Manga::query()
                ->select('manga.*', 'genre.lib_genre', 'dessinateur.nom_dessinateur', 'scenariste.nom_scenariste')
                ->join('genre', 'genre.id_genre', '=', 'manga.id_genre')
                ->join('dessinateur',  'dessinateur.id_dessinateur', '=', 'manga.id_dessinateur')
                ->join('scenariste', 'scenariste.id_scenariste', '=', 'manga.id_scenariste')
                ->where('genre.id_genre', '=', $genre)
                ->get();
            return $liste;
        } catch (QueryException $exception){

        }
    }
    public function saveManga(Manga $manga)
    {
        try {
            $manga->save();
        } catch (QueryException $exception) {
            $userMessage = "Impossible d'enregistrer le manga.";
            throw new UserException($userMessage, $exception->getMessage(), $exception->getCode());
        }
    }
    public function getManga($id){
        try {
            $manga = Manga::query()->find($id);
            return $manga;

        } catch (QueryException $exception) {
            $userMessage = "Impossible d'enregistrer le manga.";
            throw new UserException($userMessage, $exception->getMessage(), $exception->getCode());
        }
    }
    public function deleteManga($id){
        try {
            $manga = Manga::query()->find($id);
            $manga->delete();
        }
        catch (QueryException $exception) {
            $userMessage = "Impossible d'supprimer le manga.";
            throw new UserException($userMessage, $exception->getMessage(), $exception->getCode());
        }
    }
}
