
<?php

const API_URL = 'https://whenisthenextmcufilm.com/api';

$ch = curl_init(API_URL);

// Verifica que curl_init no falle
if ($ch === false) {
    die("curl_init falló");
}

// Configura para recibir la respuesta como string
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

// Ejecuta la consulta
$response = curl_exec($ch);

// Verifica si hubo un error
if ($response === false) {
    echo 'Error en cURL: ' . curl_error($ch);
    curl_close($ch);
    exit;
}

// Decodifica el JSON
$data = json_decode($response, true);

// Cierra la sesión cURL
curl_close($ch);

// Verifica si json_decode funcionó
if ($data === null) {
    echo 'Error al decodificar JSON: ' . json_last_error_msg();
    exit;
}

// Mostrar los datos


?>

<head>
    <title>
        La proxima pelicula de Marvel
    </title>
    <!-- Centered viewport -->
    <link
    rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/@picocss/pico@2/css/pico.classless.min.css"
    >
    <meta name="description" content="La proxima pelicula de Marvel">
    <meta name="viewport" content="width=device-width, initial-scale=1">
</head>

<main>
    <section>
    <h1>La Proxima pelicula de Marvel</h1>
    <img src="<?= $data["poster_url"] ?>" width="200" alt="Poster de <?= $data["title"] ?>" style="border-radius: 8px">
    </section>
    <hgroup>
        <h2><?= $data["title"]?> se estrena en <?= $data["days_until"]?> días</h2>
        <p>Fecha de estreno: <?= $data["release_date"] ?></p>
        <p>La siguiente es <?= $data["following_production"]["title"]?></p>
    </hgroup>
    <pre style="font-size: 0.5rem; overflow: auto; max-height: 300px; text-align: start;">
    <?php var_dump($data); ?>
    </pre>
</main>

<style>
    :root {
       color-scheme: light dark;
    }

    body{
       display: grid;
       place-content: center;
    }

    h1 {
       font-size: 3rem;
       color: var(--color-text, white);
    }
    section{
        text-align: center;
    }

    hgroup{
        display: flex;
        flex-direction: column;
        justify-content: center;
        text-align: center;
    }

    img{
        margin: 0 auto;
    }



</style>