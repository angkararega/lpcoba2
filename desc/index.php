<?php include('header.php');?>
        <div class="col-md-12">
                <div class="row">
                    <div class="releases"><h2 style="color: #f29e37; border: 5px solid #0500040a; background: #000000a6;text-align: center;"><i class="fa fa-film"></i> Movies</h2></div>
                        <?php
                  	if ( empty( $page ) ) {
                        	$page = 1;
                        }
			$Movie = $tmdb->getNowPlayingMovies($page);
                  	if ($Movie['results'] != null) {
                                $i = 0;
                      		foreach($Movie['results'] as $row) {

                                        if ($row['poster_path']!=null) {
                                           	$image = '///image.tmdb.org/t/p/w300'.$row['poster_path'].'?resize=300,450';
                                        }elseif ($row[backdrop_path]!=null) {
                                        	$image = '///image.tmdb.org/t/p/w300'.$row[backdrop_path].'?resize=300,450';
                                       	}else{
                                           	$image = '///'.$_gsilvers->get_domain($_gsilvers->home_url()).'/desc/include/images/no-poster-w185.jpg?resize=300,450';
                                        }	
                                ?>			
				<div class="col-md-2 col-sm-4 col-xs-6">
					<div class="movie-list text-center" data-toggle="tooltip" data-placement="top" title="<?php echo $row['original_title'];?>">
						<a href="<?php echo $_gsilvers->home_url();?>/desc/watch.php?id=<?php echo $row['id'];?>">
							<div class="thumbnail"><img src="<?php echo $image;?>" alt="<?php echo $row['original_title'];?>" class="img-responsive"></div>

							<div class="movie-list-title nowrap"><?php echo $row['original_title'];?></div>
                                                </a>
                                                <div class="label label-info"><?php echo $row['vote_average'];?>/10 by <?php echo $row['vote_count'];?> user</div>
					</div>
				</div>
				<?php 
                                if ($i++ == 17) break;
                                }   
                        }
                        ?>
                        <div class="clearfix"></div>
                    <div class="releases"><h2 style="color: #f29e37; border: 5px solid #0500040a; background: #000000a6;text-align: center;"><i class="fa fa-film"></i> TV Show</h2></div>
<?php
                  	if ( empty( $page ) ) {
                        	$page = 1;
                        }
			$Movie = $tmdb->getPopularTVShows($page);
                  	if ($Movie['results'] != null) {
                                $i = 0;
                      		foreach($Movie['results'] as $row) {

                                        if ($row['poster_path']!=null) {
                                           	$image = '///image.tmdb.org/t/p/w300'.$row['poster_path'].'?resize=300,450';
                                        }elseif ($row[backdrop_path]!=null) {
                                        	$image = '///image.tmdb.org/t/p/w300'.$row[backdrop_path].'?resize=300,450';
                                       	}else{
                                           	$image = '///'.$_gsilvers->get_domain($_gsilvers->home_url()).'/desc/include/images/no-poster-w185.jpg?resize=300,450';
                                        }	
                                ?>			
				<div class="col-md-2 col-sm-4 col-xs-6">
					<div class="movie-list text-center" data-toggle="tooltip" data-placement="top" title="<?php echo $row['original_name'];?>">
						<a href="<?php echo $_gsilvers->home_url();?>/desc/play.php?id=<?php echo $row['id'];?>">
							<div class="thumbnail"><img src="<?php echo $image;?>" alt="<?php echo $row['original_name'];?>" class="img-responsive"></div>

							<div class="movie-list-title nowrap"><?php echo $row['original_name'];?></div>
                                                </a>
                                                <div class="label label-info"><?php echo $row['vote_average'];?>/10 by <?php echo $row['vote_count'];?> user</div>
					</div>
				</div>
				<?php 
                                if ($i++ == 17) break;
                                }   
                        }
                        ?>
		</div>

	</div>
<?php include('footer.php');?>