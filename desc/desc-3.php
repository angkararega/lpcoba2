<?php 
   require_once('config.php');
   require_once('app/movies.php');
   //$short = $_gsilvers->home_url() .'/?do=watch&id='. $id ;
   $short = seo_movie( $id, $row['title'] ) ;
     function get_tiny_url($url)  {  
   	$ch = curl_init();  
   	$timeout = 5;  
   	curl_setopt($ch,CURLOPT_URL,'https://tinyurl.com/api-create.php?url='.$url);  
   	curl_setopt($ch,CURLOPT_RETURNTRANSFER,1);  
   	curl_setopt($ch,CURLOPT_CONNECTTIMEOUT,$timeout);  
   	$data = curl_exec($ch);  
   	curl_close($ch);  
   	return $data;  
   	}
   
   //daftar disini https://bitly.com/a/oauth_apps
$long_url = $short;
$apiv4 = 'https://api-ssl.bitly.com/v4/bitlinks';
$genericAccessToken = '5b3ca08066203f2c612ee5b0697b079e4ee580c3';

$data = array(
    'long_url' => $long_url
);
$payload = json_encode($data);

$header = array(
    'Authorization: Bearer ' . $genericAccessToken,
    'Content-Type: application/json',
    'Content-Length: ' . strlen($payload)
);

$ch = curl_init($apiv4);
curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, $header);
$result = curl_exec($ch);
$resultToJson = json_decode($result);
   ?>
<!DOCTYPE HTML>
<html>
   <head>
      <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>Description Movie <?php echo $config->meta_title;?></title>
      <meta name="description" content="<?php echo $config->meta_description;?>">
      <meta name="keywords" content="<?php echo $config->meta_keywords;?>">
      <meta property="og:locale" content="en_US">
      <meta property="og:type" content="article">
      <meta property="og:title" content=" | <?php echo $config->title;?>">
      <meta property="og:description" content="<?php echo $config->meta_description;?>">
      <meta property="og:url" content="<?php echo $_gsilvers->home_url();?>/">
      <meta property="og:site_name" content="<?php echo $config->meta_title;?>">
      <link rel="icon" type="image/png" href="/favicon.ico">
      <link href="//fonts.googleapis.com/css?family=Asap:400,700,400italic,700italic" rel="stylesheet" type="text/css">
      <link href="//maxcdn.bootstrapcdn.com/font-awesome/4.3.0/css/font-awesome.min.css" rel="stylesheet">
      <link href="//maxcdn.bootstrapcdn.com/bootstrap/3.3.4/css/bootstrap.min.css" rel="stylesheet">
      <link href="/app/css/mov.css" rel="stylesheet" type="text/css">
      <link href="app/css/style.css" rel="stylesheet" type="text/css">
      <script src="//ajax.googleapis.com/ajax/libs/jquery/2.1.3/jquery.min.js"></script>
      <script src="//maxcdn.bootstrapcdn.com/bootstrap/3.3.4/js/bootstrap.min.js"></script>
   </head>
   <body>
      <nav class="navbar navbar-custom navbar-static-top" role="navigation">
         <div class="container">
            <div class="navbar-header">
               <button type="button" class="navbar-toggle navbar-default" data-toggle="collapse" data-target="#togglenav">
               <span class="sr-only"></span>
               <i class="fa fa-align-justify"></i>
               </button>
               <a class="navbar-brand" href="<?php echo $_gsilvers->home_url();?>/desc"><i class="fa fa-film"></i> <?php echo $config->title;?></a>
            </div>
            <div class="collapse navbar-collapse" id="togglenav">
               <form class="navbar-form navbar-left hidden-sm" role="search" action="/desc/search.php" method="GET">
                  <div class="form-group">
                     <input type="text" name="q" class="form-control" placeholder="Search">
                  </div>
                  <button type="submit" class="btn btn-default"><i class="fa fa-search"></i></button>
               </form>
               <ul class="nav navbar-nav navbar-left navbar-right">
                  <li class="dropdown">
                     <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-expanded="false">
                     <i class="fa fa-film"></i> Movie <span class="caret"></span>
                     </a>
                     <ul class="dropdown-menu" role="menu">
                        <li><a href="<?php echo $_gsilvers->home_url();?>/desc/"><i class="fa fa-home"></i> Home</a></li>
                        <li><a href="<?php echo $_gsilvers->home_url();?>/desc/playing.php"><i class="fa fa-dot-circle-o"></i> Now Playing</a></li>
                        <li><a href="<?php echo $_gsilvers->home_url();?>/desc/toprated.php"><i class="fa fa-list-alt"></i> Top Rated</a></li>
                        <li><a href="<?php echo $_gsilvers->home_url();?>/desc/upcoming.php"><i class="fa fa-star-half-o"></i> Upcoming</a></li>
                     </ul>
                  </li>
                  <li class="dropdown">
                     <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-expanded="false">
                     <i class="fa fa-file-video-o"></i> TV Show<span class="caret"></span>
                     </a>
                     <ul class="dropdown-menu" role="menu">
                        <li><a href="<?php echo $_gsilvers->home_url();?>/desc/tv.php"><i class="fa fa-home"></i> Home</a></li>
                        <li><a href="<?php echo $_gsilvers->home_url();?>/desc/airing.php"><i class="fa fa-dot-circle-o"></i> TV shows Airing</a></li>
                        <li><a href="<?php echo $_gsilvers->home_url();?>/desc/ontheair.php"><i class="fa fa-list-alt"></i> On the Air</a></li>
                        <li><a href="<?php echo $_gsilvers->home_url();?>/desc/popular.php"><i class="fa fa-star-half-o"></i> Popular TV Series</a></li>
                     </ul>
                  </li>
               </ul>
            </div>
         </div>
      </nav>
      <div class="container box-container">
      <div class="row">
   <div class="col-md-5 item">
      <div id="google_translate_element"></div>
      <script type="text/javascript">
         function googleTranslateElementInit() {
           new google.translate.TranslateElement({pageLanguage: 'en', layout: google.translate.TranslateElement.InlineLayout.HORIZONTAL}, 'google_translate_element');
         }
      </script><script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>
   </div>
      </div>
         <div class="row">
            <div class="col-md-12">
               <div class="choice-menu">
                  <a class="btn btn-success" href="<?php echo $_gsilvers->home_url();?>/desc/watch.php?id=<?php echo $row['id'];?>">MENU UTAMA</a>
                  <a class="btn btn-primary active" href="<?php echo $_gsilvers->home_url();?>/desc/desc-1.php?id=<?php echo $row['id'];?>">DESCRIPT 1 Untuk Comment</a>
                  <a class="btn btn-primary info" href="<?php echo $_gsilvers->home_url();?>/desc/desc-2.php?id=<?php echo $row['id'];?>">DESCRIPT 2 Untuk Comment</a>
                  <a class="btn btn-primary warning" href="<?php echo $_gsilvers->home_url();?>/desc/desc-3.php?id=<?php echo $row['id'];?>">DESCRIPT 3 Untuk Comment</a>
                  <a class="btn btn-primary danger" href="<?php echo $_gsilvers->home_url();?>/desc/desc-4.php?id=<?php echo $row['id'];?>">DESCRIPT 4 Untuk Wordpress</a>
               </div>
               <div class="row" style="margin-top:25px;">
                  <div class="col-md-12">
                     <div class="row">
                        <div class="col-sm-4 col-xs-12">
                           <img src="<?php echo $images_small;?>" alt="<?php echo $row['title'];?> ()" class="img-responsive thumbnail" style="margin:0 auto;">
                           <div class="text-center">
                              <label>Ambil Gambar Besar Disini</label>
                              <textarea class="form-control"><?php echo $images;?></textarea>
                              <label>Ambil Gambar Kecil Disini</label>
                              <textarea class="form-control"><?php echo $images_small;?></textarea>
                           </div>
                        </div>
                        <div class="col-sm-8 col-xs-12">
                           <table class="table table-striped">
                              <tbody>
                                 <tr>
                                    <td>
                                       <?php echo $row['title'];?> Pelicula Completa en Español Latino<br>
                                       <br>
                                       <?php echo $row['title'];?> Pelicula Completa (<?php echo $row['title'];?>) En Español Latino Gratis<br>
                                       Ver Ahora ..►►<?php echo $short;?><br>
                                       =======================<br>
                                       <?php echo $row['title'];?> Pelicula 🔴 en Vivo ( <?php echo $row['title'];?> (<?php echo $row['title'];?>) Pelicula completa HD Espanol Latino )<br>
                                       <br>
                                       <?php echo $row['title'];?> Peliculas Completa En Vivo En Español Latino Gratis<br>
                                       Ver Ahora ..►► <?php /*echo $results['data']['url'];*/echo get_tiny_url($short);?><br>
                                       ===================================================================<br>
                                       <?php echo $row['title'];?> Full Movie Online Full HD1080p<br>
                                       <br>
                                       <?php echo $row['title'];?> Movie Full HD ~ Pelicula Completa<br>
                                       <br>
                                       Play Here..►►<?php echo $short;?><br>
                                       <br>
                                       <?php echo $row['title'];?> full movie Hd<br>
                                       <?php echo $row['title'];?> full movie Free<br>
                                       <?php echo $row['title'];?> movie watch<br>
                                       <?php echo $row['title'];?> pelicula completa<br>
                                       <?php echo $row['title'];?> film complet<br>
                                       <?php echo $row['title'];?> film completo<br>
                                       <?php echo $row['title'];?> movie Online free<br>
                                       watch <?php echo $row['title'];?> movie sub<br>
                                       ===================================================================<br>
                                       <?php echo $row['title'];?> 2020 Online-full-movie-FREE-watch [HD] Subtitles <?php echo $cast;?><br>
                                       <br>
                                       <?php echo $row['title'];?> (2020) "Full Movie"STREAMING"<br>
                                       To watch this Movie! ⇨Visit: <?php /*echo $results['data']['url'];*/echo get_tiny_url($short);?><br>
                                       <br>
                                       <?php echo $row['overview'];?><br>
                                       <br>
                                       Released: <?php echo date('Y-m-d', strtotime($row['release_date']));?><br>
                                       Runtime: <?php echo $runtime;?> minutes<br>
                                       Genre: <?php echo $genre;?><br>
                                       Stars: <?php echo $cast;?><br>
                                       ===================================================================<br>
                                       Film de <?php echo $row['title'];?> 🔴 LIVE (<?php echo $row['title'];?> (<?php echo $row['title'];?>) Film Complet HD Francais)<br>
                                       <br>
                                       <?php echo $row['title'];?> de films complets streaming vf en francais gratuit<br>
                                       Regarde ..►► <?php /*echo $results['data']['url'];*/echo get_tiny_url($short);?><br>
                                       ===================================================================<br>
                                       <a style="text-transform:uppercase"><?php echo $row['title'];?></a> FULL MOVIE HD<br>
                                       <a style="text-transform:uppercase"><?php echo $row['title'];?></a> FULL MOVIE HD ONLINE FREE <br>
                                       <br>
                                       MOVIE LINK 👉<?php echo $short;?><br>
                                       ===================================================================<br>
                                       Pelicula completa de <?php echo $row['title'];?><br>
                                       Pelicula completa de <?php echo $row['title'];?> &gt;&gt; <?php /*echo $results['data']['url'];*/echo get_tiny_url($short);?> -------------------- <?php echo $row['title'];?><br>
                                       ===================================================================<br>
                                    </td>
                                 </tr>
                              </tbody>
                           </table>
                           <table class="table table-striped">
                              <tbody>
                                 <tr>
                                    <td> 
                                       123Movies.!! WATCH <?php echo $row['title'];?> Online Full Movie HD Free<br>
                                       <a href="<?php echo $short;?>"><img src="<?php echo $images;?>" alt="<?php echo $row['title'];?>" class="img-responsive thumbnail" style="margin:0 auto;"></a>
                                       Here you can <b>watch <?php echo $row['title'];?> movie</b> online for free with English subtitles and ready for download. Available in High Definition (HD), 720p, 1080p, BrRip, DvdRip, High Quality.<br>
                                       <br>
                                       » Watch Now ► <a href="<?php echo $short;?>"><?php echo $row['title'];?> Movie</a>
                                       <br><br>
                                       | RELEASE : <?php echo date('Y-m-d', strtotime($row['release_date']));?> <br>
                                       | RUNTIME : <?php echo $runtime;?> Min.<br>
                                       | GENRE : <?php echo $cast;?>.<br>
                                       | STARS : <?php echo $cast;?>.<br>
                                       <br>
                                       Watch your favorite movies for free with over 20 million titles. It is your number one entertainment resource.<br>
                                       <br>
                                       Enjoy watching 🍿 <?php echo $row['title'];?>
                                    </td>
                                 </tr>
                              </tbody>
                           </table>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
      <?php include('footer.php');?>