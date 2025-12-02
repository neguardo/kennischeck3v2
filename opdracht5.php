<?php
$peopleArray = [
    [ "John Doe",             // Naam van de eerste persoon
     ["PHP", "JavaScript", "Python"]], // Vaardigheden van John
    
    [ "Ahmed Al-Farsi",        // Naam van de tweede persoon
      ["Java", "C#", "Ruby"]], // Vaardigheden van Ahmed

    [ "Maria Gonzalez",      // Naam van de derde persoon
      ["JavaScript", "React", "Node.js"]], // Vaardigheden van Maria

    [ "Li Wei",               // Naam van de vierde persoon
      ["Python", "Django", "Flask"]], // Vaardigheden van Li

    [ "Zahra Hassan",         // Naam van de vijfde persoon
      ["PHP", "Laravel", "JavaScript"]] // Vaardigheden van Zahra
];
echo "<table border=1>";
echo "<tr><th>Student Skills List</th></tr>";
echo "<tr><th>Naam</th><th>Vaardigheden</th></tr>";

foreach($peopleArray as $person) {
    echo "<tr>";
    echo "<td>" . $person[0] . "</td>";
    echo "<td>" . implode(', ', $person[1]) . "</td>";
    echo "</tr>";
}
?>