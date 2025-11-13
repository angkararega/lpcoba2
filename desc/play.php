<?php 
   require_once('config.php');
   require_once('app/tvseries.php');
   function generateRandomString($length = 5) {
    $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $charactersLength = strlen($characters);
    $randomString = '';
    for ($i = 0; $i < $length; $i++) {
        $randomString .= $characters[random_int(0, $charactersLength - 1)];
    }
    return $randomString;
}

function seo_1( $id, $query ) {
        global $config,$_gsilvers;
        if ( $config->seo == 'true' ):
                return $config->url . '/'.$config->url_tv.'/'.$id; 
        else:
                return $config->url . '/?action=tv&id='.$id;
        endif;
}
function seo_2( $id, $query ) {
        global $config,$_gsilvers;
        if ( $config->seo == 'true' ):
                return $config->url . '/'.$config->url_tv.'/'.$id.'/'.$_gsilvers->permalink($query); 
        else:
                return $config->url . '/?action=tv&id='.$id;
        endif;
}
function seo_3( $id, $query ) {
        global $config,$_gsilvers;
        if ( $config->seo == 'true' ):
                return $config->url . '/'.$config->url_tv.'/'.$id.'/'.$_gsilvers->permalink($query).'.html'; 
        else:
                return $config->url . '/?action=tv&id='.$id;
        endif;
}
   $short1 = seo_1( $id, $row['name'] ) ;
   $short2 = seo_2( $id, $row['name'] ) ;
   $short3 = seo_3( $id, $row['name'] ) ;
   $input_array = array($short1, $short2, $short3, $short4,); 
   $short = seo_tv( $id, $row['name'] ) ;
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
      <title>Description Series <?php echo $config->meta_title;?></title>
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
                  <a class="btn btn-success" href="/desc">Movies</a>
                  <a class="btn btn-danger" href="../desc/tv">TV Shows</a>
                  <a class="btn btn-primary active" href="./">Description</a>
               </div>
               <h1 class="text-center media-heading"><?php echo $row['name'];?> Season <?php echo $row3['season_number'];?> Episode <?php echo $row3['episode_number'];?></h1>
               <div class="row" style="margin-top:25px;">
                  <div class="col-md-12">
                     <div class="row">
                        <div class="col-sm-4 col-xs-12">
                           <img src="<?php echo $images_small;?>" alt="<?php echo $row['name'];?> Season <?php echo $row3['season_number'];?> Episode <?php echo $row3['episode_number'];?>" class="img-responsive thumbnail" style="margin:0 auto;">
                           <div class="text-center">
                              <label>Ambil Gambar Besar Disini</label>
                              <textarea class="form-control"><?php echo $images;?></textarea>
                              <label>Ambil Gambar Kecil Disini</label>
                              <textarea class="form-control"><?php echo $images_small;?></textarea>
                           </div>
                           <table class="table table-striped">
                              <thead></thead>
                              <caption class="text-center">Seasons List</caption>
                              <tbody>
                                 <tr>
                        <td><ul><?php echo $season_desc;?></li></ul></td>
                     </tr>
                              </tbody>
                           </table>
                        </div>
                        <div class="col-sm-8 col-xs-12">
                           <table class="table table-striped">
                              <tbody>
                                 <tr>
                                    <th>URL TV:</th>
                                    <td>:</td>
                                    <td> <?php echo $short;?></td>
                                 </tr>
                                 <tr>
                                    <th>Short Link:</th>
                                    <td>:</td>
                                    <td><?php /*echo $results['data']['url'];*/echo get_tiny_url($input_array[rand(0,sizeof($input_array)-1)]);?>?key=<?php echo generateRandomString();?></td>
                                 </tr>
                              </tbody>
                           </table>
                           <table class="table table-striped">
                              <thead></thead>
                              <caption class="text-center">Pilih Judul Yutub</caption>
                              <tbody>
                                 <tr>
                                    <td><?php echo $row['name'];?> Season <?php echo $row3['season_number'];?> Episode <?php echo $row3['episode_number'];?><br>
                                       <?php echo $row['name'];?> Season <?php echo $row3['season_number'];?>, Episode <?php echo $row3['episode_number'];?><br>
                                       <?php echo $row['name'];?> Season <?php echo $row3['season_number'];?> Episode <?php echo $row3['episode_number'];?> Full<br>
                                       <?php echo $row['name'];?> Season <?php echo $row3['season_number'];?>, Episode <?php echo $row3['episode_number'];?> Full<br>
                                       <?php echo $row['name'];?> Season <?php echo $row3['season_number'];?> Episode <?php echo $row3['episode_number'];?> Full Episode<br>
                                       <?php echo $row['name'];?> Season <?php echo $row3['season_number'];?>, Episode <?php echo $row3['episode_number'];?> Full Episode<br>
                                       <?php echo $row['name'];?> Season <?php echo $row3['season_number'];?> Episode <?php echo $row3['episode_number'];?> FuLL EPisode'''<br>
                                       <?php echo $row['name'];?> Season <?php echo $row3['season_number'];?>, Episode <?php echo $row3['episode_number'];?> FuLL EPisode'''<br>
                                       <?php echo $row['name'];?> Season <?php echo $row3['season_number'];?> Episode <?php echo $row3['episode_number'];?> full episodes<br>
                                       <?php echo $row['name'];?> Season <?php echo $row3['season_number'];?>, Episode <?php echo $row3['episode_number'];?> full episodes<br>
                                       <?php echo $row['name'];?> Season <?php echo $row3['season_number'];?> Episode <?php echo $row3['episode_number'];?> full Episode long<br>
                                       <?php echo $row['name'];?> Season <?php echo $row3['season_number'];?>, Episode <?php echo $row3['episode_number'];?> full Episode long<br>
                                       <?php echo $row['name'];?> Season <?php echo $row3['season_number'];?> Episode <?php echo $row3['episode_number'];?> Full Episodes Free Online<br>
                                       <?php echo $row['name'];?> Season <?php echo $row3['season_number'];?>, Episode <?php echo $row3['episode_number'];?> Full Episodes Free Online<br>
                                       <?php echo $row['name'];?> Season <?php echo $row3['season_number'];?> Episode <?php echo $row3['episode_number'];?> Full Episode Online FREE DOWNLOAD<br>
                                       <?php echo $row['name'];?> Season <?php echo $row3['season_number'];?>, Episode <?php echo $row3['episode_number'];?> Full Episode Online FREE DOWNLOAD<br>
                                       <?php echo $row['name'];?> Season <?php echo $row3['season_number'];?> Episode <?php echo $row3['episode_number'];?> Full Stream<br>
                                       <?php echo $row['name'];?> Season <?php echo $row3['season_number'];?>, Episode <?php echo $row3['episode_number'];?> Full Stream<br>
                                       <?php echo $row['name'];?> Season <?php echo $row3['season_number'];?> Episode <?php echo $row3['episode_number'];?> full hd<br>
                                       <?php echo $row['name'];?> Season <?php echo $row3['season_number'];?>, Episode <?php echo $row3['episode_number'];?> full hd<br>
                                       <?php echo $row['name'];?> Season <?php echo $row3['season_number'];?> Episode <?php echo $row3['episode_number'];?> full movie english<br>
                                       <?php echo $row['name'];?> Season <?php echo $row3['season_number'];?>, Episode <?php echo $row3['episode_number'];?> full movie english<br>
                                       watch <?php echo $row['name'];?> Season <?php echo $row3['season_number'];?> Episode <?php echo $row3['episode_number'];?> Full online<br>
                                       watch <?php echo $row['name'];?> Season <?php echo $row3['season_number'];?>, Episode <?php echo $row3['episode_number'];?> Full online<br>
                                       <?php echo $row['name'];?> Season <?php echo $row3['season_number'];?> Episode <?php echo $row3['episode_number'];?> "<?php echo $row3['name'];?>" Full TV Streaming Online<br>
                                       <?php echo $row['name'];?> Season <?php echo $row3['season_number'];?>, Episode <?php echo $row3['episode_number'];?> "<?php echo $row3['name'];?>" Full TV Streaming Online<br>
                                       <?php echo $row['name'];?> Season <?php echo $row3['season_number'];?> Episode <?php echo $row3['name'];?><br>
                                       <?php echo $row['name'];?> Season <?php echo $row3['season_number'];?>, Episode <?php echo $row3['name'];?><br>
                                    </td>
                                 </tr>
                              </tbody>
                           </table>
                           <table class="table table-striped">
                              <thead></thead>
                              <caption class="text-center">Deskripsi Youtube Satu</caption>
                              <tbody>
                                 <tr>
                                    <td onclick="selectText(this);">» P_L_A_Y~N_O_W_:][[<?php echo $input_array[rand(0,sizeof($input_array)-1)];?> ]] <?php echo $row['name'];?> Season <?php echo $row3['season_number'];?>, Episode <?php echo $row3['episode_number'];?> Full Episode<br>
                                       <br>
                                       <br>
                                       <br>
                                       <br>
                                       #<?php echo $row['name'];?> Season <?php echo $row3['season_number'];?>, Episode <?php echo $row3['episode_number'];?><br>
                                       What to Expect When You're Expecting __undefined__<br>
                                       <br>
                                       <br>
                                       Stars    : <br>
                                       Release  : <br>
                                       <br>
                                       <br>
                                       *****Subscribe to the ABS-CBN Star Cinema channel! - *****<br>
                                       <br>
                                       For the latest movie, news, trailers &amp; exclusive interviews visit our official website www.starcinema.com.ph<br>
                                       <br>
                                       Please Subscribe<br>
                                       Facebook: https://www.facebook.com/StarCinema<br>
                                       Twitter: https://twitter.com/starcinema<br>
                                       Instagram: http://instagram.com/starcinema<br>
                                       <br>
                                       <br>
                                       ? MY DESCRIPTION/INFORMATION<br>
                                       ========================================<br>
                                       <br>
                                       This IS A such Great Movie. Love it so much.<br>
                                       NO COPYRIGHT INTENDED.<br>
                                       <br>
                                       ========================================&shy;&shy;&shy;¬¬¬¬¬¬¬¬¬¬¬¬¬¬¬=======================&shy;=&shy;=&shy;=¬=¬=¬=¬=¬=¬=¬=¬=<br>
                                    </td>
                                 </tr>
                              </tbody>
                           </table>
                           <table class="table table-striped">
                              <thead></thead>
                              <caption class="text-center">Deskripsi Yutub Dua</caption>
                              <tbody>
                                 <tr>
                                    <td onclick="selectText(this);">Just clik<?php echo $input_array[rand(0,sizeof($input_array)-1)];?> TO PLAY <br>
                                       <br>
                                       <br>
                                       <br>
                                       Download and Subscribe to Our Newsletter:<?php echo $input_array[rand(0,sizeof($input_array)-1)];?>  <br>
                                       <br>
                                       Twitter: https://twitter.com/thewrap <br>
                                       Instagram: https://instagram.com/thewrap/ <br>
                                       Find us at www.TheWrap.com <br>
                                       Like MTV: https://www.facebook.com/MTV <br>
                                       Follow MTV: https://twitter.com/MTV <br>
                                       KOMA<?php echo $row['name'];?> Season <?php echo $row3['season_number'];?>, Episode <?php echo $row3['episode_number'];?>Full "Episode<br>
                                    </td>
                                 </tr>
                              </tbody>
                           </table>
                           <table class="table table-striped">
                              <thead></thead>
                              <caption class="text-center">Deskripsi Yutub Tiga</caption>
                              <tbody>
                                 <tr>
                                    <td onclick="selectText(this);">? Watch or Download ? :<?php echo $input_array[rand(0,sizeof($input_array)-1)];?> +<br>
                                       <br>
                                       Subscribe to Our Newsletter:<?php echo $input_array[rand(0,sizeof($input_array)-1)];?><br>
                                       <br>
                                       Twitter: https://twitter.com/thewrap<br>
                                       Instagram: https://instagram.com/thewrap/<br>
                                       Find us at www.TheWrap.com<br>
                                       Like MTV: https://www.facebook.com/MTV<br>
                                       Follow MTV: https://twitter.com/MTV<br>
                                       <br>
                                       +-+-+-+-+ THANK YOU +-+-+-+-+ UnIqUE +-+-+-+-+<br>
                                       <br>
                                    </td>
                                 </tr>
                              </tbody>
                           </table>
                           <table class="table table-striped">
                              <thead></thead>
                              <caption class="text-center">Deskripsi Yutub Empat</caption>
                              <tbody>
                                 <tr>
                                    <td onclick="selectText(this);">visit Here »»»<?php echo $input_array[rand(0,sizeof($input_array)-1)];?> ««« <br>
                                       Subscribe to the <?php echo $networks;?> :<br>
                                       my fanspage   :  http://Facebook.com/<?php echo $networks;?> <br>
                                       <br>
                                       <?php echo $overview;?>... <br>
                                       <br>
                                       Connect with <?php echo $networks;?> Online <br>
                                       Find <?php echo $networks;?> on Facebook: http://Facebook.com/<?php echo $networks;?> <br>
                                       Follow @<?php echo $networks;?> on Twitter: http://Twitter.com/<?php echo $networks;?> <br>
                                       Find <?php echo $networks;?> on Youtube: http://Youtube.com/<?php echo $networks;?> <br>
                                       Find <?php echo $networks;?> Official Site: http://<?php echo $networks;?>.com <br>
                                       Find <?php echo $networks;?> Connect: http://Connect.<?php echo $networks;?>.com <br>
                                       Find <?php echo $networks;?> GO: http://<?php echo $networks;?>GO.com <br>
                                       Find <?php echo $networks;?> on Instagram: http://Instagram.com/<?php echo $networks;?> <br>
                                       Find <?php echo $networks;?> on Foursquare: http://Foursquare.com/<?php echo $networks;?> <br>
                                       <br>
                                       Check out other <?php echo $networks;?> Channels <br>
                                       <?php echo $networks;?>: http://www.youtube.com/<?php echo $networks;?> <br>
                                       Game of Thrones: http://www.youtube.com/GameofThrones <br>
                                       True Blood: http://www.youtube.com/trueblood <br>
                                       <?php echo $networks;?> Sports: http://www.youtube.com/<?php echo $networks;?>sports <br>
                                       Real Time with Bill Maher: http://www.youtube.com/RealTime <br>
                                       <?php echo $networks;?> Documentary Films: http://www.youtube.com/<?php echo $networks;?>Docs <br>
                                       Cinemax: http://www.youtube.com/Cinemax <br>
                                       <?php echo $networks;?> Latino: http://www.youtube.com/<?php echo $networks;?>Latino<br>
                                    </td>
                                 </tr>
                              </tbody>
                           </table>
                           <table class="table table-striped">
                              <thead></thead>
                              <caption class="text-center">Deskripsi Nyepam FB &amp; Situs</caption>
                              <tbody>
                                 <tr>
                                    <td onclick="selectText(this);">Oh, my God.... TOOK ME HOURS TO FIND, FINALLY GOT THE LINK, <br>
                                       ☛ <?php echo $row['name'];?> Season <?php echo $row3['season_number'];?>, Episode <?php echo $row3['episode_number'];?> Full Streaming<br>
                                       <b>Playnow ➡ </b><?php echo $input_array[rand(0,sizeof($input_array)-1)];?><br>
                                       <b>Air Date  : </b><?php echo date('d F Y', strtotime($row['air_date']));?><br>
                                       <b>Runtime  : </b><?php echo $runtime;?><br>
                                       <b>Genre    : </b><?php echo $genre;?><br>
                                       <b>Stars    : </b><?php echo $cast;?><br>
                                       <b>Overview : </b><?php echo $overview;?><br>
                                       ✂UNCUT Don’t miss this, enjoy it now<br>
                                       Thank you very much<br>
                                       Good Episode be Happy enjoy to Watch...<br>
                                    </td>
                                 </tr>
                              </tbody>
                           </table>
                           <table class="table table-striped">
                              <thead></thead>
                              <caption class="text-center">Deskripsi Nyepam Posting pakai akun kesatu (Pancingan)</caption>
                              <tbody>
                                 <tr>
                                    <td onclick="selectText(this);">help me guys, where can I download and watch <?php echo $row['name'];?> Season <?php echo $row3['season_number'];?>, Episode <?php echo $row3['episode_number'];?> Full Streaming ?<br></td>
                                 </tr>
                              </tbody>
                           </table>
                           <table class="table table-striped">
                              <thead></thead>
                              <caption class="text-center">Deskripsi Nyepam komen pakai akun kedua (jawab dengan nyepam)</caption>
                              <tbody>
                                 <tr>
                                    <td onclick="selectText(this);">Sure, visit here to watch and download <?php echo $row['name'];?> Season <?php echo $row3['season_number'];?>, Episode <?php echo $row3['episode_number'];?> Full Episode Streaming ☛<?php echo $input_array[rand(0,sizeof($input_array)-1)];?><br></td>
                                 </tr>
                              </tbody>
                           </table>
                           <table class="table table-striped">
                              <thead></thead>
                              <caption class="text-center">Deskripsi Nyepam komen pakai akun ketiga (jawab dengan nyepam)</caption>
                              <tbody>
                                 <tr>
                                    <td onclick="selectText(this);">To watch and download <?php echo $row['name'];?> Season <?php echo $row3['season_number'];?>, Episode <?php echo $row3['episode_number'];?> Full Episode click here please ☛<?php echo $input_array[rand(0,sizeof($input_array)-1)];?><br></td>
                                 </tr>
                              </tbody>
                           </table>
                           <table class="table table-striped">
                              <thead></thead>
                              <caption class="text-center">Deskripsi Nyepam Inbok Pancingan (inbok manual, masukan nama yg diinbok di FULLNAME)</caption>
                              <tbody>
                                 <tr>
                                    <td onclick="selectText(this);"><b>Hi [fullname]</b>, <?php echo $row['name'];?> Season <?php echo $row3['season_number'];?>, Episode <?php echo $row3['episode_number'];?>, Air date at <?php echo date('d F Y', strtotime($row['air_date']));?>, tell me if you want to watch it online streaming, and I will tell you how to watch ;) <br></td>
                                 </tr>
                              </tbody>
                           </table>
                           <table class="table table-striped">
                              <thead></thead>
                              <caption class="text-center">Deskripsi Nyepam Inbok Balesan</caption>
                              <tbody>
                                 <tr>
                                    <td onclick="selectText(this);">ah ok, Please request the ticket of <?php echo $row['name'];?> Season <?php echo $row3['season_number'];?>, Episode <?php echo $row3['episode_number'];?> here &gt;&gt;<?php echo $input_array[rand(0,sizeof($input_array)-1)];?><br></td>
                                 </tr>
                              </tbody>
                           </table>
                        </div>
                     </div>
                  </div>
               </div>
               <?php if (!$_id[2] AND $row2 != null ):?>
      <div class="col-md-12">
      <h3 class="text-center">Episodes List</h3>
         <?php
                     if ($row2['episodes']!=null) {
                           foreach( $row2['episodes'] as $episodes) {

                                        if ($episodes['still_path']!=null) {
                                             $still_path = 'http://image.tmdb.org/t/p/w185'.$episodes['still_path'];
                                          }else{
                                             $still_path = '/app/images/no-backdrop.png';
                                        } 
                           ?>
            <div class="col-md-4 col-sm-6 col-xs-12 media">
                  <h4 class="media-heading" style="font-size: 14px;font-weight: 700;"><a href="<?php echo $_gsilvers->home_url();?>/desc/play.php?id=<?php echo $id;?>-<?php echo $episodes['episode_number'];?>" title="<?php echo $episodes['name'];?>">Episode <?php echo $episodes['episode_number'];?> : <?php echo $episodes['name'];?></a></h4>
                  <div style="font-size:12px;"><?php echo date('d F Y', strtotime($episodes['air_date']));?></div>
            </div>
            <?php 
                                }   
                        }
                        ?>
      </div>
         <?php endif;?>
            </div>
         </div>
      </div>
      <?php include('footer.php');?>