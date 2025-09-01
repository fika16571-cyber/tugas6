<!DOCTYPE html>
<html>
<head>
    <title>Volume Kubus (POST)</title>
</head>
<body>
    <h2>Hitung Volume Kubus (POST)</h2>
    <form method="post" action="">
        Sisi: <input type="number" name="sisi" required><br>
        <input type="submit" value="Hitung">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $sisi = $_POST['sisi'];
        $volume = $sisi * $sisi * $sisi;
        echo "<p>Volume kubus = $volume</p>";
    }
    ?>
</body>
</html>