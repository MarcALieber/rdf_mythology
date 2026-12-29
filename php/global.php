<?php
$GLOBALS['fuseki'] = 'http://localhost:3030/Mythologie/sparql';

require_once( "sparqllib.php" );
$db = sparql_connect( $GLOBALS['fuseki'] );
if( !$db ) { print sparql_errno() . ": " . sparql_error(). "\n"; exit; }

$GLOBALS['nspArr'] = array(
    "http://www.semanticweb.org/mythologies/greek/mortal/"=>"gmo:",
    "http://www.semanticweb.org/mythologies/greek/immortal/"=>"gim:",
    "http://www.semanticweb.org/ontologies/mythologies#"=>":",
    "http://www.semanticweb.org/mythologies/class#"=>"m:",
    "http://www.semanticweb.org/mythologies/property#"=>"p:",
    "http://www.semanticweb.org/mythologies/temple/"=>"temple:",
    "http://www.semanticweb.org/mythologies/geography/"=>"geo:",
    "http://www.semanticweb.org/mythologies/scheme/"=>"sch:",
    "http://www.semanticweb.org/mythologies/author/"=>"auth:",
    "http://www.semanticweb.org/mythologies/animal/"=>"mytha:",
    "http://www.semanticweb.org/mythologies/plant/"=>"mythp:",
    "http://www.semanticweb.org/mythologies/greek/city/"=>"city:",
    "http://www.semanticweb.org/mythologies/roman/immortal/"=>"rim:",
    "http://www.semanticweb.org/mythologies/roman/mortal/"=>"rmo:",
    "http://www.semanticweb.org/mythologies/symbol/"=>"symb:",
    "http://www.semanticweb.org/mythologies/"=>"graph:",
    "http://www.wikidata.org/entity/"=>"wd:",
    "http://www.w3.org/1999/02/22-rdf-syntax-ns#"=>"rdf:",
    "http://www.w3.org/2000/01/rdf-schema#"=>"rdfs:",
    "http://www.w3.org/2002/07/owl#"=>"owl:",
    "http://www.w3.org/2004/02/skos/core#"=>"skos:",
    "http://www.w3.org/XML/1998/namespace"=>"xml:",
    "http://www.w3.org/2001/XMLSchema#"=>"xsd:");

//function convertUri based on saved namespaces
function getAbrev(string $uri)
{
    $out=''; 
    if ($uri=='') {$out='XXX';} else {
    foreach($GLOBALS['nspArr'] as $x=>$x_value)
    {
        if (str_contains($uri,$x)) {$out= str_replace($x,$x_value,$uri);break;};
    }
    if ($out=='') {$out='XX?'.$uri;};
    }
    return $out;
}
?>
