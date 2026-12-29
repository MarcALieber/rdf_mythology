<?php
declare(strict_types=1);
include 'global.php';

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP RDF Demo</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="page">
        <section class="card2">
            <h1>RDF Mythology (PHP)</h1>
            <p>Note : Fuseki must be running <?php echo $GLOBALS['fuseki']?></p>
            <table>
                <tr>
                   <td><a href="mainTreeHtml.php">Main Tree</a></td>
                   <td><a href="check1.php?qid=2">Data quality checks</a></td>
                </tr>
                <tr>
                    <td><a href="doSearch.php?qid=1">Search</a></td>
                    <td><a href="sparql1.php?qid=2&qid2=0">Sparql queries</a></td>
                </tr>
                <tr>
                    <td><a href="doMetamodelSearch.php?qid=1">Metamodel Search</a></td>
                    <td><a href="Shacl.php">Shacl checks (todo)</a></td>
                </tr>
                <tr>
                   <td><a href="getOlympian.php?qid=1">list of greek Olympian gods</a></td>
                   <td><a href="listNamespaces.php">List namespaces</a></td>
                </tr>
                <tr>
                   <td><a href="README.html">Read me</a></td>
                   <td><a href="listImmortal.php">list of Immortals</a></td>
                </tr>
            </table>            
        </section>
    </main>
</body>
</html>

