<?php 

if ( $id ):
$row = $tmdb->getMovie($id);



//echo '<pre>'; print_r( $row ); echo '</pre>';

if (is_array($row['production_countries']))
{
        $countrys = array();foreach($row['production_countries'] as $result) : $countrys[] = $result['name'];endforeach;
        $country = implode( ", ",$countrys );
}
if (is_array($row['keywords']['keywords']))

                        {

                                $keyword = array();foreach($row['keywords']['keywords'] as $result) : $keyword[] = '#'.$result['name'];endforeach;
                                $keywords = implode(" ",$keyword);
                        }
if (is_array($row['production_companies']))
{
        $companys = array();foreach($row['production_companies'] as $result) : $companys[] = $result['name'];endforeach;
        $company = implode( ", ",$companys );
}

if (is_array($row['spoken_languages']))
{
        $language = array();foreach($row['spoken_languages'] as $result) : $language[] = $result['name'];endforeach;
        $languages = implode(", ",$language);
}

if (is_array($row['credits']['cast']))
{       
        $ic = 0;$casts = array();foreach($row['credits']['cast'] as $result) :$casts[] = $result['name'];if ($i++ == 5) break;endforeach;
        $cast = implode(", ",$casts);
}

if (is_array($row['credits']['crew']))
{       
        $ic = 0;$crews = array();foreach($row['credits']['crew'] as $result) :$crews[] = $result['job'].": ".$result['name'];if ($i++ == 5) break;endforeach;
        $crew = implode("<br> ",$crews);
}
if (is_array($row['credits']['crew']))
{       
        $ic = 0;$productions = array();foreach($row['credits']['crew'] as $result) :$productions[] = $result['job'].": ".$result['name'];if ($i++ == 5) break;endforeach;
        $production = implode(", ",$productions);
}

if (is_array($row['genres'])){
        $genres  = array();foreach($row['genres'] as $result) : $genres[] = $result['name'];endforeach;
        $genre = implode(", ",$genres);
}
                     	if (is_array($row['alternative_titles']['results']))
                     	{
                             	$alternative = array();foreach($row['alternative_titles']['results'] as $result) : $alternative[] = $result['title'];endforeach;
                             	$alternative_titles = implode(", ",$alternative);
                     	}

                //if ($row3['images']['stills']!=null) {
                        //shuffle($row3['images']['stills']);
                        //foreach($row3['images']['stills'] as $result) {
                                //$images = 'https://image.tmdb.org/t/p/original' . $result['file_path'];
                        //}
                //} else {
                        //$images = '/data/images/no-backdrop.png';
                //}
                //if ($row['poster_path']!=null){
                        //$images_small = 'https://image.tmdb.org/t/p/w185' . $row['poster_path'];
                //} elseif ($row['backdrop_path']!=null){
                        //$images_small = 'https://image.tmdb.org/t/p/w185' . $row['backdrop_path'];
                //} else {
                        //$images_small = '/data/images/no-poster-w185.jpg';
                //}
                if ($row['images']['backdrops']!=null) {
                        shuffle($row['images']['backdrops']);
                        foreach($row['images']['backdrops'] as $result) {
                                $images = 'https://image.tmdb.org/t/p/original' . $result['file_path'];
                        }
                } elseif ($row['images']['posters']!=null){
                        shuffle($row['images']['posters']);
                        foreach($row['images']['posters'] as $result) {
                                $images = 'https://image.tmdb.org/t/p/original' . $result['file_path'];
                        }
                } else {
                        $images = '/data/images/no-backdrop.png';
                }



if ($row['poster_path']!=null)
{
        $images_small = 'https://image.tmdb.org/t/p/w185' . $row['poster_path'];
} elseif ($row['backdrop_path']!=null){
        $images_small = 'https://image.tmdb.org/t/p/w185' . $row['backdrop_path'];
} else {
        $images_small = '/data/images/no-poster-w185.jpg';
}


if ($row['poster_path']!=null)
{
        $hours = floor( $row['runtime'] / 60);
        $minutes = ( $row['runtime'] % 60);
        $runtime = '0'.$hours.':'.$minutes.':36';
}else{
        $runtime = '01:42:36';
}
if($row['vote_average'] > 0) {
	$index_rating =  $row['vote_average'];
	$empty_rating =  11 - $index_rating;
} else {
	$index_rating =  0;
	$empty_rating = 10;
}
$vote_average = $row['vote_average'];
$vote_count   = $row['vote_count'];
endif;

?>