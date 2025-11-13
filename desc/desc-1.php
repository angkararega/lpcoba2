<?php 
   require_once('config.php');
   require_once('app/movies.php');
   function generateRandomString($length = 6) {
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
                return $config->url . '/'.$config->url_movie.'/'.$id; 
        else:
                return $config->url . '/?action=movie&id='.$id;
        endif;
}
function seo_2( $id, $query ) {
        global $config,$_gsilvers;
        if ( $config->seo == 'true' ):
                return $config->url . '/'.$config->url_movie.'/'.$id.'/'.$_gsilvers->permalink($query); 
        else:
                return $config->url . '/?action=movie&id='.$id;
        endif;
}
function seo_3( $id, $query ) {
        global $config,$_gsilvers;
        if ( $config->seo == 'true' ):
                return $config->url . '/'.$config->url_movie.'/'.$id.'/'.$_gsilvers->permalink($query).'.html'; 
        else:
                return $config->url . '/?action=movie&id='.$id;
        endif;
}
   $short1 = seo_1( $id, $row['title'] ) ;
   $short2 = seo_2( $id, $row['title'] ) ;
   $short3 = seo_3( $id, $row['title'] ) ;
   $input_array = array($short1, $short2, $short3,); 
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
               <div class="row" style="margin-top:20px;">
                  <div class="col-md-12">
                     <div class="row">
                        <div class="col-sm-8 col-xs-12">
                           <?php echo $row['title'];?> "FullMovie"STREAMING"<br> <br><br><?php echo $row['overview'];?><br><br>Released: <?php echo date('Y-m-d', strtotime($row['release_date']));?><br>Runtime: <?php echo $row['runtime'];?> minutes<br>Genre: <?php echo $genre;?><br>Stars: <?php echo $cast;?><br>
                           <hr>
                           <div class="text-center">
                              <div>
                                 <label>FORMAT 1</label>
                                 <input type="text" style="color:black" value="🎥PlayNow🎞️🍿<?php echo $short1;?>?key=<?php echo generateRandomString();?>" id="myInput1" rows="5">
                                 <button onclick="myInput1()" style="color:black">Copy text</button>
                                 <script>
                                    function myInput1() {
                                      var copyText = document.getElementById("myInput1");
                                      copyText.select();
                                      copyText.setSelectionRange(0, 99999)
                                      document.execCommand("copy");
                                      alert("Copied the text: " + copyText.value);
                                    }
                                 </script>
                              </div>
                              <div>
                                 <label>FORMAT 2</label>
                                 <input type="text" style="color:black" value="🎥PlayNow🎞️🍿<?php echo $short2;?>?key=<?php echo generateRandomString();?>" id="myInput2" rows="5">
                                 <button onclick="myInput2()" style="color:black">Copy text</button>
                                 <script>
                                    function myInput2() {
                                      var copyText = document.getElementById("myInput2");
                                      copyText.select();
                                      copyText.setSelectionRange(0, 99999)
                                      document.execCommand("copy");
                                      alert("Copied the text: " + copyText.value);
                                    }
                                 </script>
                              </div>
                              <div>
                                 <label>FORMAT 3</label>
                                 <input type="text" style="color:black" value="🎥PlayNow🎞️🍿<?php echo $short3;?>?key=<?php echo generateRandomString();?>" id="myInput3" rows="5">
                                 <button onclick="myInput3()" style="color:black">Copy text</button>
                                 <script>
                                    function myInput3() {
                                      var copyText = document.getElementById("myInput3");
                                      copyText.select();
                                      copyText.setSelectionRange(0, 99999)
                                      document.execCommand("copy");
                                      alert("Copied the text: " + copyText.value);
                                    }
                                 </script>
                              </div>
                              <div style="margin-top:20px;">
                                 <label>Shortlink 1</label>
                                 <input type="text" style="color:black" value="🎥PlayNow🎞️🍿 <?php /*echo $results['data']['url'];*/echo get_tiny_url($short1);?>?key=<?php echo generateRandomString();?>" id="shortlink1" rows="5">
                                 <button onclick="shortlink1()" style="color:black">Copy text</button>
                                 <script>
                                    function shortlink1() {
                                      var copyText = document.getElementById("shortlink1");
                                      copyText.select();
                                      copyText.setSelectionRange(0, 99999)
                                      document.execCommand("copy");
                                      alert("Copied the text: " + copyText.value);
                                    }
                                 </script>
                              </div>
                              <div style="margin-top:20px;">
                                 <label>Shortlink 2</label>
                                 <input type="text" style="color:black" value="🎥PlayNow🎞️🍿 <?php /*echo $results['data']['url'];*/echo get_tiny_url($short2);?>?key=<?php echo generateRandomString();?>" id="shortlink2" rows="5">
                                 <button onclick="shortlink2()" style="color:black">Copy text</button>
                                 <script>
                                    function shortlink2() {
                                      var copyText = document.getElementById("shortlink2");
                                      copyText.select();
                                      copyText.setSelectionRange(0, 99999)
                                      document.execCommand("copy");
                                      alert("Copied the text: " + copyText.value);
                                    }
                                 </script>
                              </div>
                              <div style="margin-top:20px;">
                                 <label>Shortlink 3</label>
                                 <input type="text" style="color:black" value="🎥PlayNow🎞️🍿 <?php /*echo $results['data']['url'];*/echo get_tiny_url($short3);?>?key=<?php echo generateRandomString();?>" id="shortlink3" rows="5">
                                 <button onclick="shortlink3()" style="color:black">Copy text</button>
                                 <script>
                                    function shortlink3() {
                                      var copyText = document.getElementById("shortlink3");
                                      copyText.select();
                                      copyText.setSelectionRange(0, 99999)
                                      document.execCommand("copy");
                                      alert("Copied the text: " + copyText.value);
                                    }
                                 </script>
                              </div>
                              <div style="margin-top:20px;">
                                 <label>Shortlink 4</label>
                                 <input type="text" style="color:black" value="🎥PlayNow🎞️🍿 <?php /*echo $results['data']['url'];*/echo get_tiny_url($short);?>?key=<?php echo generateRandomString();?>" id="shortlink" rows="5">
                                 <button onclick="shortlink()" style="color:black">Copy text</button>
                                 <script>
                                    function shortlink() {
                                      var copyText = document.getElementById("shortlink");
                                      copyText.select();
                                      copyText.setSelectionRange(0, 99999)
                                      document.execCommand("copy");
                                      alert("Copied the text: " + copyText.value);
                                    }
                                 </script>
                              </div>
                              <hr>
                              <a class="btn btn-success" onclick="window.location.reload();">Generate Link</a>
                              <hr>
                           </div>
                        </div>
                        <div class="col-sm-4 col-xs-12" style="margin-top:20px;">
                           <table class="table table-striped">
                              <tbody>
                                 <tr>
                                    <td>
                                       Note:<br><br>
                                       Untuk mendapatkan link baru, silahkan klik "Generate Link" kemudian klik "Copy text"<br> 
                                       <br>
                                       FORMAT 1:<br>
                                       WATCH NOW FULL MOVIE ONLINE HD 🆓▶️‼️ 👉WATCH NOW🔥✔🎬🎥 [<?php echo $short;?>]<br>
                                       <br>
                                       FORMAT 2:<br>
                                       🔥🎥 🎞 𝐖𝐀𝐓𝐂𝐇 𝐍𝐎𝐖 🎬 [<?php /*echo $results['data']['url'];*/echo get_tiny_url($short);?>] 👈Click😍
                                       <br>
                                       <a href="<?php echo $input_array[rand(0,sizeof($input_array)-1)];?>"><img src="<?php echo $images;?>" alt="<?php echo $row['title'];?>" class="img-responsive thumbnail" style="margin:0 auto;"></a>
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