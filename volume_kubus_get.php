<!DOCTYPE html>
<html>
<head>
    <title>Volume Kubus (GET)</title>
</head>
<body>
    <h2>Hitung Volume Kubus (GET)</h2>
    <form method="get" action="">
        Sisi: <input type="number" name="sisi" required><br>
        <input type="submit" value="Hitung">
    </form>

    <?php
    if (isset($_GET['sisi'])) {
        $sisi = $_GET['sisi'];
        $volume = $sisi * $sisi * $sisi;
        echo "<p>Volume kubus = $volume</p>";
    }
    ?>
</body>
</html>






