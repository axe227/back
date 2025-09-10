<!DOCTYPE html>
<html>
<head>
    <title>Liste des Vignettes</title>
</head>
<body>
    <h1>Vignettes</h1>
    <ul>
        @foreach ($vignettes as $vignette)
            <li>{{ $vignette->nom }}</li>
        @endforeach
    </ul>
</body>
</html>
