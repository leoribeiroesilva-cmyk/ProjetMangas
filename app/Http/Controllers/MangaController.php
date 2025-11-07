<?php

namespace App\Http\Controllers;
use App\Models\Dessinateur;
use App\Models\Manga;
use App\Models\Genre;
use App\Models\Scenariste;
use App\Services\DessinateurService;
use App\Services\GenreService;
use App\Services\MangaService;
use App\Services\ScenaristeService;
use Illuminate\Http\Request;
use Exception;
use Illuminate\Validation\ValidationException;

class MangaController extends Controller
{
    public function listMangas()
    {
        try {
            $service = new MangaService();
            $mangas = $service->getListMangas();
            $titre = "Liste des mangas";
            foreach ($mangas as $manga) {
                if (!file_exists('assets\\images\\'. $manga->couverture)) {
                    $manga->couverture = "erreur.png";
                }
            }
            return view('listMangas', compact('mangas',  'titre'));
        } catch (Exception $exception) {
            return view('error', compact('exception'));
        }
    }
    public function selectGenre(){
        try{
            $service = new GenreService();
            $genres = $service->getListGenres();

            return view('selectGenre', compact('genres'));
        } catch (Exception $exception) {
            return view('error', compact('exception'));
        }
    }
    public function addManga()
    {
        try {
            $manga = new Manga();
            return $this->showManga($manga);
        } catch (Exception $exception) {
            return view('error', compact('exception'));
        }
    }
    public function validManga(Request $request)
    {
        try {
            $service = new MangaService();
            $id = $request->input('id');
            if ($id) {
                $manga = $service->getManga($id);
            } else {
                $manga = new Manga();
            }

            $manga->titre = $request->input('titre');
            $manga->id_genre = $request->input('genre');
            $manga->id_dessinateur = $request->input('dessinateur');
            $manga->id_scenariste = $request->input('scenariste');
            $manga->prix = $request->input('prix');

            $couv = $request->file('couv');
            if  ($couv) {
                $manga->couverture = $couv->getClientOriginalName();
                $couv->move(public_path() . '\assets\images' , $manga->couverture);
            }

            try {
                $request->validate([
                    'titre' => 'required|max:250',
                    'genre' => 'required|exists:genre,id_genre',
                    'dessinateur' => 'required|exists:dessinateur,id_dessinateur',
                    'scenariste' => 'required|exists:scenariste,id_scenariste',
                    'prix' => 'required|numeric|between:1,1000'
                ]);
                if (!$manga->couverture) {
                    throw ValidationException::withMessages(['couv' => 'veuillez choisir une couverture']);
                }
            } catch (ValidationException $exception) {
                return $this->showManga($manga)->withErrors($exception->validator);
            }
            $service->saveManga($manga);
            return redirect(route('listMangas'));
        } catch (Exception $exception) {
            return view('error', compact('exception'));
        }
    }

    public function validGenre(Request $request)
    {
        try {
            $service = new MangaService();
            $id_genre = $request->input('genre');

            $genres = GenreService::getListGenres();
            $mangas = $service->getListMangasByGenre($id_genre);
            $genre = GenreService::getGenre($id_genre);
            $titre = "Liste des mangas par genre : {$genre -> lib_genre} ";
            foreach ($mangas as $manga) {
                if (!file_exists('assets\\images\\'. $manga->couverture)) {
                    $manga->couverture = "erreur.png";
                }
            }
            return view('listMangas', compact('genres', 'mangas',  'id_genre',  'titre', 'genre'));
        } catch (Exception $exception) {
            return view('error', compact('exception'));
        }
    }
    public function editManga($id)
    {
        try {
            $service = new MangaService();
            $manga = $service->getManga($id);
            return $this->showManga($manga);
        } catch (Exception $exception) {
            return view('error', compact('exception'));
        }
    }
    public function removeManga($id)
    {
        try {
            $service = new MangaService();
            $service->deleteManga($id);
            return redirect(route('listMangas'));
        } catch (Exception $exception) {
            return view('error', compact('exception'));
        }
    }
    private function showManga(Manga $manga)
    {
        $serviceG = new GenreService();
        $genres = $serviceG->getListGenres();
        $serviceD = new DessinateurService();
        $dessinateurs = $serviceD->getListDessinateur();
        $serviceS = new ScenaristeService();
        $scenaristes = $serviceS->getListScenariste();
        return view('formManga', compact('genres','dessinateurs','scenaristes','manga'));
    }
}
