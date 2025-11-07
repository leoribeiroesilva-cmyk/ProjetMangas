@extends('layouts.master')

@section('content')
    <form method="POST" action="{{url('/validerManga')}}" enctype="multipart/form-data">
        {{csrf_field() }}

        <h1>@if ($manga->id_manga)
                Fiche
            @else
                Ajout
            @endif d'un manga</h1>
        <div class="col-md-12 card card-body bg-light">
            <input type="hidden" name="id" value="{{ $manga->id_manga }}">

            <div class="form-group">
                <label class="col-md-3">Titre</label>
                <div class="col-md-6">
                    <input type="text" name="titre" value="{{ $manga->titre }}"  />
                </div>
            </div>
            <div class="form-group">
                <label class="col-md-3">Genre</label>
                <div class="col-md-6">
                    <select class="form-select @error('genre') broder-danger @enderror" name="genre" >
                        <option value="" disabled selected>Sélectionnez un genre</option>
                        @foreach($genres as $genre)
                            <option value="{{ $genre->id_genre }}" @if($manga->id_genre == $genre->id_genre) selected @endif>{{ $genre->lib_genre }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label class="col-md-3">Dessinateur</label>
                <div class="col-md-6">
                    <select class="form-select @error('dessinateur') broder-danger @enderror" name="dessinateur" >
                        <option value="" disabled selected>Sélectionnez un dessinateur</option>
                        @foreach($dessinateurs as $dessinateur)
                            <option
                                value="{{ $dessinateur->id_dessinateur }}" @if($manga->id_dessinateur == $dessinateur->id_dessinateur) selected @endif>{{ $dessinateur->nom_dessinateur }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label class="col-md-3">Scenariste</label>
                <div class="col-md-6">
                    <select class="form-select @error('scenariste') broder-danger @enderror" name="scenariste" >
                        <option value="" disabled selected>Sélectionnez un scenariste</option>
                        @foreach($scenaristes as $scenariste)
                            <option value="{{ $scenariste->id_scenariste }}" @if($manga->id_scenariste == $scenariste->id_scenariste) selected @endif>{{ $scenariste->nom_scenariste }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label class="col-md-3 @error('prix') broder-danger @enderror">Prix</label>
                <div class="col-md-4">
                    <input type="number" name="prix" value="{{ $manga->prix }}"  />
                </div>
            </div>
            <div class="form-group">
                <label class="col-md-3">Couverture :</label>
                <div class="col-md-6">
                    <input type="hidden" name="MAX_FILE_SIZE" value="204800">
                    <input type="file" accept="image/*" name="couv" class="form-control">
                </div>
            </div>
            <div class="form-group">
                <div class="col-md-12 col-md-offset-3">
                    <button type="submit" class="btn btn-primary">
                        Valider
                    </button>
                    <button type="button" class="btn btn-secondary"
                            onclick="if (confirm('Annuler la saisie ?')) window.location='{{url('/')}}'; ">
                        Annuler
                    </button>
                </div>
            </div>
        </div>
    </form>
    @if($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
@endsection
