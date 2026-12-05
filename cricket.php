
<html>
<head>
<title>Cricket</title>

<style>
table {
    width: 50%;
    border-collapse: collapse;
}

th, td {
    border: 1px solid black;
    padding: 10px;
    text-align: center;
}

th {
    background-color: #fff2f2;
}

h1 {
    text-align: center;
}
</style>
</head>

<body bgcolor="lightblue">

<center>
<h1>Indian Cricket Players</h1>

<?php

$indianplayers = array("virat", "rohit", "pandya", "bumrah", "gill");

$playerearnings = array(
    "virat" => 10000,
    "rohit" => 12000,
    "pandya" => 9990,
    "bumrah" => 9950,
    "gill" => 9900
);

echo "<table>";
echo "<thead>";
echo "<tr>";
echo "<th>Player Name</th>";
echo "<th>Earnings (Monthly)</th>";
echo "</tr>";
echo "</thead>";

echo "<tbody>";

foreach ($indianplayers as $player) {
    echo "<tr>";
    echo "<td>" . htmlspecialchars($player) . "</td>";
    echo "<td>" . number_format($playerearnings[$player]) . "</td>";
    echo "</tr>";
}

echo "</tbody>";
echo "</table>";

?>

</center>
</body>
</html>

