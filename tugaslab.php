<?php

echo "<h2>Tugas Table perkalian 1 sampai 10</h2>";

echo "<table border = '1' style = 'border - collapse: collapse;'>";

echo "<tr>";
echo "<td>bilangan</td>";
for ($i = 1; $i <= 10; $i++) {
    echo "<td style = 'background: lime;'>$i</td>";
}
echo "</tr>";

for ($i = 1; $i <= 10; $i++) {
    echo "<tr>";
    echo "<td style = 'background: lime;'>$i</td>"; 

    for ($j = 1; $j <= 10; $j++) {
        echo "<td>" . ($i * $j) . "</td>";
    }

    echo "</tr>";
}

echo "</table>";

?>