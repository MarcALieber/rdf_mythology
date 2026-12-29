<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Entities</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
  <main class="page">
  <section class="card">
       <h1>Entities</h1>
       
<?php
//require_once( "sparqllib.php" );
include 'global.php';

//$db = sparql_connect( $GLOBALS['fuseki'] );
//if( !$db ) { print sparql_errno() . ": " . sparql_error(). "\n"; exit; }

$sparql ='PREFIX owl: <http://www.w3.org/2002/07/owl#>
prefix rdfs: <http://www.w3.org/2000/01/rdf-schema#>
PREFIX myth: <http://www.semanticweb.org/ontologies/mythologies#>
Prefix g: <http://www.semanticweb.org/mythologies/>
PREFIX skos: <http://www.w3.org/2004/02/skos/core#>
select ?SubClassOf ?class ?label (count(?ent) as ?cnt)
where {graph g:metamodel {?class rdfs:subClassOf* myth:Immortel ; rdfs:subClassOf ?SubClass .
    OPTIONAL {?class skos:prefLabel ?label filter (langmatches(lang(?label), "en")) }.
    BIND(REPLACE(STR(?SubClass), "http://www.semanticweb.org/ontologies/mythologies#", "" ) AS ?SubClassOf) .
    OPTIONAL {graph g:data {?ent a ?class}}
   }
}  group by ?class ?label ?SubClassOf ?o2
order by ?SubClassOf ?class';

$result = sparql_query( $sparql );

if( !$result ) { print sparql_errno() . ": " . sparql_error(). "\n"; exit; }

$fields = sparql_field_array( $result );

print "<p>Number of rows: ".sparql_num_rows( $result )."</p>";
print "<table class='example_table'>";
?>
<div class="table-wrap">
 <table>
  <thead>
     <tr><th>SubClass of</th><th>Category</th><th>name</th><th>count</th></tr>
  </thead>
 <tbody>

<?php
$link = '';
$cnt=0;
$name= '';
while( $row = sparql_fetch_array( $result ) )
{
    print "<tr>";
    foreach( $fields as $field )
    {
        if ($field=='cnt') {
            $cnt = $row[$field];
            if ($cnt==0) {
              print "<td>0</td>";
            } else {
                echo "<td><a href=getConcepts.php?uri=".urlencode($link)."&name=". str_replace(' ','_',$name). ">".$cnt."</a></td>";
            }
        }
        elseif ($field=='class')
        {   $link = $row[$field];
            print "<td>$row[$field]</td>";
        }
        elseif ($field=='label')
        {   $name = $row[$field];
        print "<td>$row[$field]</td>";
        }
        else 
        {print "<td>$row[$field]</td>";}
    }
    print "</tr>";
}
?>

   </tbody>
 </table>
 </div>
</section>
</main>
<button onclick="location.href='indexMyth.php'" type="button">Home</button>
</body>
</html>