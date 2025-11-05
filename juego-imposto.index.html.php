<?php



$jugadores = ["Carlos", "Ana", "Luis", "Sofía", "Pedro"];


$impostor = $jugadores[array_rand($jugadores)];


echo "<h2>👾 Juego del Impostor 👾</h2>";
echo "<p>Hay un impostor entre los siguientes jugadores:</p>";

foreach ($jugadores as $nombre) {
    echo "- $nombre <br>";
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $eleccion = $_POST['nombre'];

    echo "<hr>";
    if ($eleccion == $impostor) {
        echo "<h3>✅ ¡Correcto! $impostor era el impostor.</h3>";
    } else {
        echo "<h3>❌ Fallaste... $eleccion era inocente. El impostor era $impostor.</h3>";
    }
    echo '<a href="">Jugar de nuevo 🔁</a>';
    exit;
}
?>
<form method="POST">
    <p>¿Quién crees que es el impostor?</p>
    <select name="nombre">
        <?php
        foreach ($jugadores as $nombre) {
            echo "<option value='$nombre'>$nombre</option>";
        }
        ?>
    </select>
    <button type="submit">Confirmar</button>
</form>
