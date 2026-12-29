<?php
//function data( string $queryID) {
function getSparql(int $queryID)
{
    //echo '<h1>ID='. $queryID.'</h1>' ;
    
    $sparql1 ='select ?graph (count(?s) as ?cnt)
where {graph ?graph {?s ?p ?o   }
} group by ?graph';
        
    $sparql2 ='PREFIX skos: <http://www.w3.org/2004/02/skos/core#>
PREFIX owl: <http://www.w3.org/2002/07/owl#>
PREFIX rdfs: <http://www.w3.org/2000/01/rdf-schema#>
Prefix g: <http://www.semanticweb.org/mythologies/>
SELECT DISTINCT ?class ?subClassOf ?label ?labelF ?description
WHERE {graph g:metamodel {
  ?class a owl:Class.
  OPTIONAL { ?class rdfs:subClassOf ?subClassOf}
  OPTIONAL { ?class rdfs:label ?label}
  OPTIONAL { ?class skos:prefLabel ?label filter (langmatches(lang(?label), "en")) }
    OPTIONAL { ?class skos:prefLabel ?labelF filter (langmatches(lang(?labelF), "fr")) }
  OPTIONAL { ?class rdfs:comment ?description}
  OPTIONAL { ?class skos:definition ?description}
  }} order by ?subClassOf ?class';
    
    $sparql3 ='PREFIX owl: <http://www.w3.org/2002/07/owl#>
PREFIX rdfs: <http://www.w3.org/2000/01/rdf-schema#>
Prefix g: <http://www.semanticweb.org/mythologies/>
SELECT DISTINCT ?prop
WHERE {graph g:metamodel {
  ?prop a owl:ObjectProperty.
  }} order by ?prop';
    
    $sparql4 ='PREFIX owl: <http://www.w3.org/2002/07/owl#>
PREFIX rdfs: <http://www.w3.org/2000/01/rdf-schema#>
Prefix g: <http://www.semanticweb.org/mythologies/>
SELECT DISTINCT ?prop ?subPropertyOf ?domain ?range
WHERE {graph g:metamodel {
  ?prop a owl:DatatypeProperty.
    OPTIONAL { ?prop rdfs:subPropertyOf ?subPropertyOf}
    OPTIONAL { ?prop rdfs:domain ?domain}
    OPTIONAL { ?prop rdfs:range ?range}
  }} order by ?prop';
    
    $sparql5 ='prefix rdfs: <http://www.w3.org/2000/01/rdf-schema#>
PREFIX myth: <http://www.semanticweb.org/ontologies/mythologies#>
Prefix g: <http://www.semanticweb.org/mythologies/>
prefix p: <http://www.semanticweb.org/mythologies/property#>
select ?ent ?father ?mother 
where { graph g:data { ?ent p:hasFather ?father; p:hasMother ?mother .
      ?father a ?class .
      ?mother a ?class2 .
      graph g:metamodel {?class rdfs:subClassOf* myth:Immortel .
                         ?class2 rdfs:subClassOf* myth:Mortals .
}}} group by ?ent ?father ?mother ';
    
    $sparql6 ='prefix rdfs: <http://www.w3.org/2000/01/rdf-schema#>
PREFIX myth: <http://www.semanticweb.org/ontologies/mythologies#>
Prefix g: <http://www.semanticweb.org/mythologies/>
prefix p: <http://www.semanticweb.org/mythologies/property#>
select ?ent ?father ?mother
where { graph g:data { ?ent p:hasFather ?father; p:hasMother ?mother .
      ?father a ?class .
      ?mother a ?class2 .
      graph g:metamodel {?class rdfs:subClassOf* myth:Mortals .
                         ?class2 rdfs:subClassOf* myth:Immortel .
}}} group by ?ent ?father ?mother ';
    
    $sparql7 ='PREFIX skos: <http://www.w3.org/2004/02/skos/core#>
prefix rdfs: <http://www.w3.org/2000/01/rdf-schema#>
PREFIX myth: <http://www.semanticweb.org/ontologies/mythologies#>
Prefix g: <http://www.semanticweb.org/mythologies/>
prefix sch: <http://www.semanticweb.org/mythologies/scheme/> 
select ?ent ?label ?wikidata
where { graph g:data { ?ent skos:inScheme sch:Argonauts; 
                       OPTIONAL {?ent skos:prefLabel ?label filter (langmatches(lang(?label), "fr")) }
                       OPTIONAL {?ent skos:exactMatch ?wikidata . FILTER(regex(str(?wikidata), "www.wikidata.org" ) )  }
  }
}';
    
    
    if ($queryID==1) {
        $out['a'] = $sparql1;
        $out['b'] = "1 - List of named graphs";
        $out['c'] = "query1";}
    elseif ($queryID==2) {
        $out['a'] = $sparql2;
        $out['b'] = "2 - model list of classes";
        $out['c'] = "query2";}
    elseif ($queryID==3) {
        $out['a'] = $sparql3;
        $out['b'] = "3 - model list of object properties";
        $out['c'] = "query3";}
    elseif ($queryID==4) {
        $out['a'] = $sparql4;
        $out['b'] = "4 - model list of data properties";
        $out['c'] = "query4";}
    elseif ($queryID==5) {
        $out['a'] = $sparql5;
        $out['b'] = "5 - concepts where hasFather = immortal and hasMother = Mortals";
        $out['c'] = "query5";}
    elseif ($queryID==6) {
        $out['a'] = $sparql6;
        $out['b'] = "6 - concepts where hasFather = Mortals and hasMother = immortals";
        $out['c'] = "query6";}
    elseif ($queryID==7) {
        $out['a'] = $sparql7;
        $out['b'] = "7 - list of entities part of scheme = Argonauts";
        $out['c'] = "query7";}
    return $out;
}
?>