<?php

// 1. Variabel
$bangun = true;
$matahari = "tidak terik";
$kondisi = "pemanasan";
$selesaiJogging = true;
$pendinginan = true;
$jogging = true;
$polaMakan = true;
$pemanasan = false;
$teknik = false;

// 2. Satu kondisi positif
if ($bangun) {
    echo "Kita dapat berjogging pada pagi hari.<br>";
}

// 3. Satu kondisi negatif
if (!$bangun) {
    echo "Kita berjogging di bawah teriknya matahari.<br>";
}

// 4. Dua kondisi
if ($matahari == "terik") {
    echo "Kita tidak akan berjogging.<br>";
} else {
    echo "Kita akan berjogging.<br>";
}

// 5. Lebih dari 2 kondisi
if ($kondisi == "pemanasan") {
    echo "Jogging kita lancar.<br>";
} elseif ($kondisi == "lancar") {
    echo "Kita sehat.<br>";
} elseif ($kondisi == "tidak sehat") {
    echo "Kita akan cedera.<br>";
} elseif ($kondisi == "cedera") {
    echo "Kita akan dirawat medis.<br>";
} else {
    echo "Kita mengeluarkan biaya.<br>";
}

// 6. Nested if (bersarang)
if ($selesaiJogging) {
    if ($pendinginan) {
        echo "Otot tubuh lebih rileks.<br>";
    } else {
        echo "Otot tubuh menjadi tegang.<br>";
    }
}

// 7. Kondisi DAN
if ($jogging && $polaMakan) {
    echo "Tubuh menjadi lebih sehat.<br>";
}

// 8. Kondisi ATAU
if (!$pemanasan || !$teknik) {
    echo "Otot akan cedera.<br>";
}

?>