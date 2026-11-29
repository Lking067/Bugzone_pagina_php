
<?php

$tituloPagina = 'Noticias';
$pagina_actual = 'noticias';

$conexion = require __DIR__ . '/config/database.php';

// USUARIO DE PRUEBA
$usuario_id = 1;

// OBTENER CATEGORIAS
$consultaCategorias = $conexion->query(
    "SELECT id, nombre FROM categorias ORDER BY nombre"
);

$categorias = $consultaCategorias->fetchAll();

// PUBLICAR NOTICIA
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $titulo = trim($_POST['tituloNoticia'] ?? '');
    $contenido = trim($_POST['textoNoticia'] ?? '');
    $imagen = trim($_POST['imagenNoticia'] ?? '');
    $categoria_id = (int)($_POST['categoriaNoticia'] ?? 0);

    if ($titulo === '' || $contenido === '' || $categoria_id <= 0) {
        die('Completá todos los campos obligatorios.');
    }

    if ($imagen !== '' && !filter_var($imagen, FILTER_VALIDATE_URL)) {
        die('La URL de la imagen no es válida.');
    }

    // COMPROBAR CATEGORIA
    $verificar = $conexion->prepare(
        "SELECT id FROM categorias WHERE id = ?"
    );

    $verificar->execute([$categoria_id]);

    if (!$verificar->fetch()) {
        die('La categoría seleccionada no existe.');
    }

    // INSERTAR EN MYSQL
    $sql = "INSERT INTO noticias
            (usuario_id, categoria_id, titulo, contenido,
             imagen_url, estado)
            VALUES (?, ?, ?, ?, ?, 'publicada')";

    $consulta = $conexion->prepare($sql);

    $consulta->execute([
        $usuario_id,
        $categoria_id,
        $titulo,
        $contenido,
        $imagen !== '' ? $imagen : null
    ]);

    header('Location: noticias.php?publicada=1');
    exit;
}

// OBTENER NOTICIAS
$sql = "SELECT
            noticias.*,
            categorias.nombre AS categoria_nombre,
            usuarios.nombre AS usuario_nombre
        FROM noticias
        INNER JOIN categorias
            ON noticias.categoria_id = categorias.id
        INNER JOIN usuarios
            ON noticias.usuario_id = usuarios.id
        WHERE noticias.estado = 'publicada'
        ORDER BY noticias.fecha_publicacion DESC";

$consulta = $conexion->query($sql);

$noticias = $consulta->fetchAll();

require_once __DIR__ . '/includes/header.php';

?>

<section class="pagina-noticias">

    <h1>NOTICIAS GAMER</h1>

    <p>
        Enterate de las últimas novedades del mundo
        de los videojuegos y la tecnología.
    </p>

    <?php if (isset($_GET['publicada'])): ?>
        <p>¡Noticia publicada correctamente!</p>
    <?php endif; ?>

    <div class="barra-busqueda">

        <input
            type="search"
            id="buscarNoticia"
            placeholder="Buscar noticias..."
        >

        <button
            type="button"
            onclick="mostrarFormularioNoticia()"
        >
            + Agregar noticia
        </button>

    </div>

    <form
        id="formNoticia"
        class="formulario-noticia"
        method="POST"
        action="noticias.php"
        hidden
    >

        <h2>Publicar noticia</h2>

        <label for="tituloNoticia">Título</label>

        <input
            id="tituloNoticia"
            name="tituloNoticia"
            type="text"
            required
            maxlength="150"
        >

        <label for="textoNoticia">Descripción</label>

        <textarea
            id="textoNoticia"
            name="textoNoticia"
            required
            rows="4"
        ></textarea>

        <label for="categoriaNoticia">Categoría</label>

        <select
            id="categoriaNoticia"
            name="categoriaNoticia"
            required
        >

            <option value="">Seleccionar categoría</option>

            <?php foreach ($categorias as $categoria): ?>

                <option value="<?= (int)$categoria['id'] ?>">
                    <?= htmlspecialchars($categoria['nombre'], ENT_QUOTES, 'UTF-8') ?>
                </option>

            <?php endforeach; ?>

        </select>

        <label for="imagenNoticia">
            URL de imagen (opcional)
        </label>

        <input
            id="imagenNoticia"
            name="imagenNoticia"
            type="url"
            placeholder="https://ejemplo.com/imagen.jpg"
        >

        <button type="submit">Publicar</button>

        <button
            type="button"
            onclick="ocultarFormularioNoticia()"
        >
            Cancelar
        </button>

    </form>

    <div id="contenedorNoticias" class="contenedor-noticias">

        <?php foreach ($noticias as $noticia): ?>

            <article class="tarjeta-noticia">

                <?php if (!empty($noticia['imagen_url'])): ?>

                    <img
                        src="<?= htmlspecialchars($noticia['imagen_url'], ENT_QUOTES, 'UTF-8') ?>"
                        alt="Imagen de la noticia"
                        onerror="this.style.display='none'"
                    >

                <?php endif; ?>

                <div class="texto-noticia">

                    <h2>
                        <?= htmlspecialchars($noticia['titulo'], ENT_QUOTES, 'UTF-8') ?>
                    </h2>

                    <p>
                        <?= nl2br(htmlspecialchars($noticia['contenido'], ENT_QUOTES, 'UTF-8')) ?>
                    </p>

                    <small>
                        Categoría:
                        <?= htmlspecialchars($noticia['categoria_nombre'], ENT_QUOTES, 'UTF-8') ?>
                    </small>

                    <br>

                    <small>
                        Publicado por:
                        <?= htmlspecialchars($noticia['usuario_nombre'], ENT_QUOTES, 'UTF-8') ?>
                    </small>

                    <br>

                    <small>
                        Fecha:
                        <?= htmlspecialchars($noticia['fecha_publicacion'], ENT_QUOTES, 'UTF-8') ?>
                    </small>

                </div>

            </article>

        <?php endforeach; ?>

        <?php if (empty($noticias)): ?>

            <p>Todavía no hay noticias publicadas.</p>

        <?php endif; ?>

    </div>

</section>

<script>

const formularioNoticia = document.getElementById('formNoticia');
const buscarNoticia = document.getElementById('buscarNoticia');

function mostrarFormularioNoticia() {
    formularioNoticia.hidden = false;
}

function ocultarFormularioNoticia() {
    formularioNoticia.reset();
    formularioNoticia.hidden = true;
}

buscarNoticia.addEventListener('input', function() {

    const texto = this.value.toLowerCase();

    document.querySelectorAll('.tarjeta-noticia').forEach(function(tarjeta) {

        tarjeta.style.display =
            tarjeta.textContent.toLowerCase().includes(texto) ? '' : 'none';

    });

});

</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
