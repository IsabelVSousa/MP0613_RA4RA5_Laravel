<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Movies List</title>

    <!-- Add Bootstrap CSS link -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">

    <!-- Include any additional stylesheets or scripts here -->
</head>

<body class="container">

    <h1 class="mt-4">Lista de Peliculas</h1>
    <ul>
        <li><a href=/filmout/oldFilms>Pelis antiguas</a></li>
        <li><a href=/filmout/newFilms>Pelis nuevas</a></li>
        <li><a href=/filmout/films>Pelis</a></li>
        <li><a href=/filmout/filmsByYear>Pelis x año</a></li>
        <li><a href=/filmout/filmsByGenre>Pelis x categoria</a></li>
        <li><a href=/filmout/sortFilms>Pelis de nuevas a antiguas</a></li>
        <li><a href=/filmout/countFilms>Contador de pelis</a></li>
    </ul>
    <!-- Add Bootstrap JS and Popper.js (required for Bootstrap) -->
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>

    <!-- Include any additional HTML or Blade directives here -->
    <h2>Crear nueva película</h2>

    {{-- Usar route('nombreRuta') para generar la URL --}}
    <form action="{{ route('createFilm') }}" method="POST">
        {{-- Token CSRF (obligatorio en Laravel) --}}
        {{--     name, as free text
                 year, as number
                 genre, as free text
                 country, as free text
                 duraƟon, as number
                 url image, as free text --}}
        {{ csrf_field() }}

        <label for="name">Nombre</label>
        <input type="text" name="name" id="name" required>
        <br>

        <label for="year">Año de estreno</label>
        <input type="number" name="year" id="year" required>
        <br>

        <label for="genre">Género</label>
        <input type="text" name="genre" id="genre" required>
        <br>

        <label for="country">País</label>
        <input type="text" name="country" id="country" required>
        <br>

        <label for="duration">Duración</label>
        <input type="number" name="duration" id="duration" required>
        <br>

        <label for="url">Url</label>
        <input type="url" name="url" id="url" required>
        <br>

        <input type="submit" value="Enviar" />
    </form>

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $e)
                <li>{{ $e }}</li>
            @endforeach
        </ul>
    @endif
</body>

</html>
