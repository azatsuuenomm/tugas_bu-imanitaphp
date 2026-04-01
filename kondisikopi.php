<?php
$cuaca = "panas";
$kopi = "dingin";
$rasa = "pahit";
$jenis_kopi = "latte";
$topping = "cream";
$kopi_habis = false;
$ada_gula = false;

echo "<h3>HASIL PROGRAM KOPI</h3>";

// ============================
// 1 & 2. KONDISI CUACA
// ============================
echo "<b>Kondisi Cuaca:</b><br>";
if ($cuaca == "panas") {
    echo "- Beli es kopi dingin<br>";
}

if ($cuaca == "hujan") {
    echo "- Tidak membeli es kopi<br>";
}

// ============================
// 3. DUA KONDISI
// ============================
echo "<br><b>Kondisi Suhu Kopi:</b><br>";
if ($kopi == "panas") {
    echo "- Minum perlahan<br>";
} else {
    echo "- Hangatkan kopi terlebih dahulu<br>";
}

// ============================
// 4. BANYAK KONDISI
// ============================
echo "<br><b>Jenis Kopi:</b><br>";
if ($jenis_kopi == "cappuccino") {
    echo "- Tambah bubuk cokelat<br>";
} elseif ($jenis_kopi == "latte") {
    echo "- Tambah gula<br>";
} elseif ($jenis_kopi == "americano") {
    echo "- Tambah sedikit gula<br>";
} elseif ($jenis_kopi == "espresso") {
    echo "- Langsung minum<br>";
} elseif ($jenis_kopi == "mocha") {
    echo "- Tambah whipped cream<br>";
} elseif ($kopi_habis) {
    echo "- Beli kopi lagi<br>";
} else {
    echo "- Tanya ke penjual<br>";
}

// ============================
// 5. KONDISI BERSARANG
// ============================
echo "<br><b>Kondisi Rasa (Nested):</b><br>";
if ($rasa == "pahit") {
    if ($ada_gula) {
        echo "- Kopi siap diminum<br>";
    } else {
        echo "- Tambahkan gula terlebih dahulu<br>";
    }
}

// ============================
// 6. KONDISI AND
// ============================
echo "<br><b>Kondisi AND:</b><br>";
if ($kopi == "dingin" && $rasa == "manis") {
    echo "- Langsung minum<br>";
} elseif ($kopi == "dingin" && $rasa == "pahit") {
    echo "- Tambahkan gula<br>";
}

// ============================
// 7. KONDISI OR
// ============================
echo "<br><b>Kondisi OR:</b><br>";
if ($jenis_kopi == "latte" || $topping == "cream") {
    echo "- Nikmati dengan santai<br>";
} elseif ($jenis_kopi == "espresso" || $topping == "tanpa") {
    echo "- Minum dengan cepat<br>";
}

?>