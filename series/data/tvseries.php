<?php
$_id = explode('-',$id);

if ( $id ){
        $row = $tmdb->getTVShow($_id[0]);

        //echo '<pre>'; print_r( $row ); echo '</pre>';
$first_air_date = $row['first_air_date'];
                        $last_air_date = $row['last_air_date'];
                        $year = date('Y', strtotime( $last_air_date ) );
                        $run_time0 = isset($row['episode_run_time'][0]) ? $row['episode_run_time'][0] : '26';
                        $run_time1 = isset($row['episode_run_time'][1]) ? $row['episode_run_time'][1] : '14';
                        //$run_time2 = isset($row['episode_run_time'][2]) ? $row['episode_run_time'][2] : '20';
                        $runtime = '00:'.$run_time0. ':'.$run_time1;
                        $vote_count = $row['vote_count'];
                        $number_of_episodes = $row['number_of_episodes'];
                        $number_of_seasons = $row['number_of_seasons'];
                        $status = $row['status'];
        if ($_id[2] != null){

                $row3 = $tmdb->getTVSeason($_id[0], '/season/' . $_id[1] . '/episode/'. $_id[2]);

                        //echo '<pre>'; print_r( $row3 ); echo '</pre>';

                if ($row3[overview]!=null) {
                        $overview = $row3[overview];
                } else {
                        $overview = $row[overview];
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
                        //$images = '/assets/images/no-backdrop.png';
                //}
                //if ($row['poster_path']!=null){
                        //$images_small = 'https://image.tmdb.org/t/p/w185' . $row['poster_path'];
                //} elseif ($row['backdrop_path']!=null){
                        //$images_small = 'https://image.tmdb.org/t/p/w185' . $row['backdrop_path'];
                //} else {
                        //$images_small = '/assets/images/no-poster.png';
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
                        $images = '/assets/images/no-backdrop.png';
                }
                if (is_array($row3['credits']['cast'])){
                        $casts = array();
                        foreach($row3['credits']['cast'] as $result) {
                                $casts[] = '<span itemprop="actor" itemscope itemtype="https://schema.org/Person"><span itemprop="name">' . $result['name'] . ' (' . $result['character'] . ')</span></span>, ';             
                        }
                        $cast = implode( ", ",$casts );
                }
                //if (is_array($row3['guest_stars'])){
                        //$guest = array();
                        //foreach($row3['guest_stars'] as $result) {
                                //$guest[] = '<span itemprop="actor" itemscope itemtype="https://schema.org/Person"><span itemprop="name">' . $result['name'] . ' (' . $result['character'] . ')</span></span>';             
                        //}
                        //$guest_stars = implode( ", ",$guest );
                //}
                if($row3['vote_average'] > 0) {
	                $index_rating =  $row3['vote_average'];
	                $empty_rating =  11 - $index_rating;
                } else {
	                $index_rating =  0;
	                $empty_rating = 10;
                }
                $vote_average = $row3['vote_average'];
                $vote_count   = $row3['vote_count'];
        }elseif ($_id[1] != null){

                $row2 = $tmdb->getTVSeason($_id[0], '/season/'.$_id[1]);

                       //echo '<pre>'; print_r( $row2 ); echo '</pre>';

                $overview = $row['overview'];
                $episodec = count($row2['episodes']);

                //if ($row2[episodes][$_id[1]]['still_path']!=null) {
                        //$images = 'https://image.tmdb.org/t/p/original' . $row2['episodes'][$_id[1]][still_path];
                //} else {
                        //$images = '/assets/images/no-backdrop.png';
                //}

                //if ($row2['images']['posters']!=null){
                        //shuffle($row2['images']['posters']);
                        //foreach($row2['images']['posters'] as $result) {
                                //$images_small = 'https://image.tmdb.org/t/p/w185' . $result['file_path'];
                        //}
                //} else {
                        //$images_small = '/assets/images/no-poster.png';
                //}

                if (is_array($row['credits']['cast'])) {
                        $casts = array();
                        foreach($row['credits']['cast'] as $result) {
                                $casts[] = '<span itemprop="actor" itemscope itemtype="https://schema.org/Person"><span itemprop="name">' . $result['name'] . ' (' . $result['character'] . ')</span></span>';             
                        }
                        $cast = implode( ", ",$casts );
                }
                     	if (is_array($row['alternative_titles']['results']))
                     	{
                             	$alternative = array();foreach($row['alternative_titles']['results'] as $result) : $alternative[] = $result['title'];endforeach;
                             	$alternative_titles = implode(", ",$alternative);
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
        }else{
                $overview = $row['overview'];

                if (is_array($row['credits']['cast'])) {
                        $casts = array();
                        foreach($row['credits']['cast'] as $result) {
                                $casts[] = '<span itemprop="actor" itemscope itemtype="https://schema.org/Person"><span itemprop="name">' . $result['name'] . ' (' . $result['character'] . ')</span></span>';             
                        }
                        $cast = implode( ", ",$casts );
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

        }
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
                        $images = '/assets/images/no-backdrop.png';
                }

                if ($row['poster_path']!=null){
                        $images_small = 'https://image.tmdb.org/t/p/w185' . $row['poster_path'];
                } elseif ($row['backdrop_path']!=null){
                        $images_small = 'https://image.tmdb.org/t/p/w185' . $row['backdrop_path'];
                } else {
                        $images_small = '/assets/images/no-poster.png';
                }
        if ($row['seasons']!=null) { 
                foreach($row['seasons'] as $result) {
                         if( $result['season_number'] == 0 ) {
                                continue;
                         }
                         $season_list .= '<li><a href="/tv/play.php?id='.$row['id'].'-'.$result['season_number'].'">Season '.$result['season_number'].'</a>  - <small>'.date('F d, Y', strtotime($result['air_date'])).'</small></li>';
                }
        }
        if ($row['seasons']!=null) { 
                foreach($row['seasons'] as $result) {
                         if( $result['season_number'] == 0 ) {
                                continue;
                         }
                         $season_streaming .= '<li><a href="/play.php?id='.$row['id'].'-'.$result['season_number'].'">Season '.$result['season_number'].'</a> (<small>'.$result['episode_count'].' episode</small>) - <small>'.date('F d, Y', strtotime($result['air_date'])).'</small></li>';
                }
        }
        if (is_array($row['genres'])) {
                $genres  = array();foreach($row['genres'] as $result) : $genres[] = $result['name'];endforeach;
                $genre = implode(", ",$genres);
        }
        if (is_array($row['keywords']['results'])){
                $keyword = array();foreach($row['keywords']['results'] as $result) : $keyword[] = $result['name'];endforeach;
                $keywords = implode(", ",$keyword);
        }

        if ($_id[2] != null):
                $movie_title = ' Season '.$row3['season_number'].' Episode '.$row3['episode_number'].' : '. $row3['name'];
                $streaming_title = ' Season '.$row3['season_number'].' Episode '.$row3['episode_number'];
        elseif($_id[1] != null):
                $movie_title = ' '.$row2['name'];
                $streaming_title = ' '.$row2['name'];
        endif;

        if ($row['episode_run_time'][0]!=null)
        {
                $hours = floor( $row['episode_run_time'][0] / 60);
                $minutes = ( $row['episode_run_time'][0] % 60);
                $runtime = '0'.$hours.':'.$minutes.':26';
        }else{
                $runtime = '00:45:02';
        }
     	     	     	if (is_array($row['networks']))
     	     	     	{
             	     	     	$countrys = array();foreach($row['networks'] as $result) : $countrys[] = $result['name'];endforeach;
             	     	     	$networks = implode( ", ",$countrys );
     	     	     	}

}
?>