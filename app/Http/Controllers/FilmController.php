<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;

use Illuminate\Http\Request;


class FilmController extends Controller
{

    /**
     * Read films from storage
     */
    public static function readFilms(): array
    {
        $films = Storage::json('/public/films.json');
        return $films;
    }
    /**
     * List films older than input year 
     * if year is not infomed 2000 year will be used as criteria
     */
    public function listOldFilms($year = null)
    {
        $old_films = [];
        if (is_null($year))
            $year = 2000;

        $title = "Listado de Pelis Antiguas (Antes de $year)";
        $films = FilmController::readFilms();

        foreach ($films as $film) {
            //foreach ($this->datasource as $film) {
            if ($film['year'] < $year)
                $old_films[] = $film;
        }
        return view('films.list', ["films" => $old_films, "title" => $title]);
    }
    /**
     * List films younger than input year
     * if year is not infomed 2000 year will be used as criteria
     */
    public function listNewFilms($year = null)
    {
        $new_films = [];
        if (is_null($year))
            $year = 2000;

        $title = "Listado de Pelis Nuevas (Después de $year)";
        $films = FilmController::readFilms();

        foreach ($films as $film) {
            if ($film['year'] >= $year)
                $new_films[] = $film;
        }
        return view('films.list', ["films" => $new_films, "title" => $title]);
    }
    /**
     * Lista TODAS las películas o filtra x año o categoría.
     */
    public function listFilms($year = null, $genre = null)
    {
        $films_filtered = [];

        $title = "Listado de todas las pelis";
        $films = FilmController::readFilms();

        //if year and genre are null
        if (is_null($year) && is_null($genre))
            return view('films.list', ["films" => $films, "title" => $title]);

        //list based on year or genre informed
        foreach ($films as $film) {
            if ((!is_null($year) && is_null($genre)) && $film['year'] == $year) {
                $title = "Listado de todas las pelis filtrado x año";
                $films_filtered[] = $film;
            } else if ((is_null($year) && !is_null($genre)) && strtolower($film['genre']) == strtolower($genre)) {
                $title = "Listado de todas las pelis filtrado x categoria";
                $films_filtered[] = $film;
            } else if (!is_null($year) && !is_null($genre) && strtolower($film['genre']) == strtolower($genre) && $film['year'] == $year) {
                $title = "Listado de todas las pelis filtrado x categoria y año";
                $films_filtered[] = $film;
            }
        }
        return view("films.list", ["films" => $films_filtered, "title" => $title]);
    }
    /**
     * Lista TODAS las películas filtra x categoría.
     */
    public function listFilmsByGenre($genre = null)
    {
        $films_filtered = [];

        $title = "Listado de todas las pelis x categoria";
        $films = FilmController::readFilms();

        //if year and genre are null
        if (is_null($genre))
            return view('films.list', ["films" => $films, "title" => $title]);

        //list based on year or genre informed
        foreach ($films as $film) {
            if (!is_null($genre) && strtolower($film['genre']) == strtolower($genre)) {
                $title = "Listado de todas las pelis filtrado x categoria";
                $films_filtered[] = $film;
            }
        }
        return view("films.list", ["films" => $films_filtered, "title" => $title]);
    }
    /**
     * Lista TODAS las películas o filtra x año 
     */
    public function listFilmsByYear($year = null)
    {
        $films_filtered = [];

        $title = "Listado de pelis filtradas x año";
        $films = FilmController::readFilms();

        //if year is null
        if (is_null($year))
            return view('films.list', ["films" => $films, "title" => $title]);

        //list based on year 
        foreach ($films as $film) {
            if ((!is_null($year)) && $film['year'] == $year) {
                $title = "Listado de todas las pelis filtrado x año";
                $films_filtered[] = $film;
            }
        }

        return view("films.list", ["films" => $films_filtered, "title" => $title]);
    }
    /**
     * List films yonger to older
     */
    public function listSortFilms()
    {

        $title = "Listado de Pelis Nuevas a Antiguas";
        $films = FilmController::readFilms();

        usort($films, fn($a, $b) => $b['year'] <=> $a['year']);

        return view('films.list', ["films" => $films, "title" => $title]);
    }

    public function listCountFilms()
    {
        $title = "Contador de peliculas";
        $films = FilmController::readFilms();

        $count = count($films);

        return view('films.count', ["count" => $count, "title" => $title]);
    }

    public function isFilm($name = null)
    {
        // with name createFilm
        // i. check if film name exists calling isFilm funcƟon
        // ii. if it does not exist,
        // 1. add it and show all films calling listFilms funcƟon
        // iii. if it exists,
        // 1. go to welcome page showing proper error

        if (empty($name)) {
            return false;
        }

        $films = self::readFilms();

        foreach ($films as $film) {

            if (strtolower(trim($film['name'])) === strtolower(trim($name))) {
                return true;
            }
        }

        return false;
    }

    public function createfilm(Request $request)
    {
        // Obtener todos los datos
        $datos = $request->all();

        // Obtener valores específicos
        $name = $request->input('name');
        $year = $request->input('year');
        $genre = $request->get('genre');
        $country = $request->get('country');
        $duration = $request->get('duration');
        $url = $request->get('url');

        // Validar datos
        $validado = $request->validate([
            'name' => 'required|string|max:255',
            'year' => 'required|integer|min:1800|max:' . date('Y'),
            'genre' => 'sometimes|in:Accion,Comedia,rama',
            'country' => 'required|string|max:255',
            'duration' =>  'required|integer|min:30|max:500',
            'url' => ['required', 'url'],
        ]);

        if ($this->isFilm($validado['name'])) {
            //$title = "Esta pelicula ya existe";
            //return view('welcome', ["title" => $title]);
            return redirect('/')
                ->with('error', 'Película ya existente');
        }

        // dd($request);

        $films = self::readFilms();

        // $films[] = [
        //     'name' => $validado['name'],
        //     'year' => $validado['year'],
        //     'genre' => $validado['genre'] ?? null,
        //     'country' => $validado['country'],
        //     'duration' => $validado['duration'],
        //     'url' => $validado['url'],
        // ];

        $films[] = $validado;

        Storage::put('/public/films.json', json_encode($films));

        // Storage::disk('public')->put(
        //     'films.json',
        //     json_encode($films, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
        // );

        //generar el json??
        // Redirigir con mensaje de éxito
        return redirect()->route('listFilms')
            ->with('success', 'Película creada correctamente');
    }
}
