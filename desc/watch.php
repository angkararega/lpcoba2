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
      <div class="">
   <div class="col-md-5 item">
      <div id="google_translate_element"></div>
      <script type="text/javascript">
         function googleTranslateElementInit() {
           new google.translate.TranslateElement({pageLanguage: 'en', layout: google.translate.TranslateElement.InlineLayout.HORIZONTAL}, 'google_translate_element');
         }
      </script><script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>
   </div>
      </div>
         <div class="">
            <div class="">
               <div class="choice-menu">
                  <a class="btn btn-success" href="<?php echo $_gsilvers->home_url();?>/desc/watch.php?id=<?php echo $row['id'];?>">MENU UTAMA</a>
                  <a class="btn btn-primary active" href="<?php echo $_gsilvers->home_url();?>/desc/desc-1.php?id=<?php echo $row['id'];?>">DESCRIPT 1 Untuk Comment</a>
                  <a class="btn btn-primary info" href="<?php echo $_gsilvers->home_url();?>/desc/desc-2.php?id=<?php echo $row['id'];?>">DESCRIPT 2 Untuk Comment</a>
                  <a class="btn btn-primary warning" href="<?php echo $_gsilvers->home_url();?>/desc/desc-3.php?id=<?php echo $row['id'];?>">DESCRIPT 3 Untuk Comment</a>
                  <a class="btn btn-primary danger" href="<?php echo $_gsilvers->home_url();?>/desc/desc-4.php?id=<?php echo $row['id'];?>">DESCRIPT 4 Untuk Wordpress</a>
               </div>
               <div class="" style="margin-top:20px;">
                  <div class="">
                     <div class="">
                        <div class="">
                           <p style="text-transform:uppercase"><?php echo $row['title'];?></p>
                           <p>Release: <?php echo date('Y-m-d', strtotime($row['release_date']));?></p>
                           <hr>
                           <div class="text-center">
                              <div>
                                 <label>FORMAT 1</label>
                                 <input type="text" style="color:black" value="▶️🎥 <?php echo $short1;?>?key=<?php echo generateRandomString();?>" id="myInput1" rows="5">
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
                                 <input type="text" style="color:black" value="▶️🎥 <?php echo $short2;?>?key=<?php echo generateRandomString();?>" id="myInput2" rows="5">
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
                                 <input type="text" style="color:black" value="▶️🎥 <?php echo $short3;?>?key=<?php echo generateRandomString();?>" id="myInput3" rows="5">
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
                                 <label>Shortlink </label>
                                 <input type="text" style="color:black" value="🎥 <?php /*echo $results['data']['url'];*/echo get_tiny_url($short1);?>?key=<?php echo generateRandomString();?>" id="shortlink1" rows="5">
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
                                 <input type="text" style="color:black" value="🎥 <?php /*echo $results['data']['url'];*/echo get_tiny_url($short2);?>?key=<?php echo generateRandomString();?>" id="shortlink2" rows="5">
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
                                 <input type="text" style="color:black" value="🎥 <?php /*echo $results['data']['url'];*/echo get_tiny_url($short3);?>?key=<?php echo generateRandomString();?>" id="shortlink3" rows="5">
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
                                 <label>hortlink 4</label>
                                 <input type="text" style="color:black" value="🎥 <?php /*echo $results['data']['url'];*/echo get_tiny_url($short);?>?key=<?php echo generateRandomString();?>" id="shortlink5" rows="5">
                                 <button onclick="shortlink5()" style="color:black">Copy text</button>
                                 <script>
                                    function shortlink5() {
                                      var copyText = document.getElementById("shortlink5");
                                      copyText.select();
                                      copyText.setSelectionRange(0, 99999)
                                      document.execCommand("copy");
                                      alert("Copied the text: " + copyText.value);
                                    }
                                 </script>
                              </div>
                              <hr>
                              <a class="btn btn-success" onclick="window.location.reload();">Generate Link</a>
                           </div>
                        </div>
                        <div class="" style="margin-top:20px;">
                           <table class="table table-striped" id="exportMe">
                              <tbody>
   <tr>
   <td style="border-color:white;">                                
   <img src="<?php echo $images_small;?>" style="width:100%;height:auto">
   </td>
   </tr>
    <tr>
   <td style="border-color:white;">
   <img src="<?php echo $images;?>" style="width:100%;height:auto">
   </td>
   </tr>
<tr>
   <td style="border-color:white;">
   <?php echo $row['title'];?>
   </td>
   </tr>
<tr>
   <td style="border-color:white;">
   <?php echo $short;?>
   </td>
   </tr>
<tr>
   <td style="border-color:white;">
   <?php echo $row['id'];?>
   </td>
   </tr>                                           <tr>
   <td style="border-color:white;">
   [IndAvIdeo-<?php echo $languages;?>] <?php echo $row['title'];?> <?php echo date('Y', strtotime($row['release_date']));?> Full Movie Online Free - HD Download
   </td>
   </tr>
   <tr>
   <td style="border-color:white;">
<br>[IndAvIdeo-<?php echo $languages;?>] <?php echo $row['title'];?> <?php echo date('Y', strtotime($row['release_date']));?> Full Movie Online Free - HD Download
<br>
<br>
<br>
<br>📂 𝗪𝗮𝘁𝗰𝗵 𝗡𝗼𝘄 ►► <?php echo $input_array[rand(0,sizeof($input_array)-1)];?>
<br>
<br>[~VideA-<?php echo $languages;?>] <?php echo $row['title'];?> Full <?php echo date('Y', strtotime($row['release_date']));?> Movie Hungarian HD-1080p
<br>[IndAvIdeo-<?php echo $languages;?>] <?php echo $row['title'];?> <?php echo date('Y', strtotime($row['release_date']));?> Full  Movie Online Free - HD Download
<br>[Video <?php echo $languages;?>] <?php echo $row['title'];?> Full Movie <?php echo date('Y', strtotime($row['release_date']));?> Indavideo <?php echo $languages;?> 1080p
<br>
<br>► Click <?php echo $short;?>  to see the movie <?php echo $row['title'];?> - Full HD
<br>
<br>Genre: <?php echo $genre;?>
<br>
<br>Original language: <?php echo $languages;?>
<br>
<br>Artist: <?php echo $cast;?>
<br>
<br>Release date (theaters):  <?php echo date('d, M Y', strtotime($row['release_date']));?>
<br>
<br>Duration: <?php echo $runtime;?>
<br>
<br><?php echo $crew;?>
<br>
<br>Distributor: <?php echo $country;?>
<br>
<br>Production Company: <?php echo $company;?>
<br>
<br>✪✪✪
<br>HD 1080P | 4K UHD | 1080P-HD | 720P HD | MKV | MP4 | FLV | DVD |
<br>All Languages | Hungary | English<?php echo $languages;?> | Spanish | French | German | Italian | Dutch | Japan | Czech | Korean | Portuguese | Russian | Serbian | Swedish | Slovak | Bulgarian |
<br>
<br>Copyright Disclaimer Under Section 107 of the Copyright Act 1976, allowance is fany de for ""fair use"" for purposes such as criticism, comment, news reporting, teaching, scholarship, and research. Fair use is a use permitted by copyright statute that might otherwise be infringing. Non-profit, educational or personal use tips the balance in favor of fair use. No copyright infringement intended.
<br>
<br>You can search it on google:
<br><?php echo $row['title'];?> Teljes film
<br>Ver <?php echo $row['title'];?> pelicula
<br>Regarder <?php echo $row['title'];?> vf/streaming
<br>Guarda <?php echo $row['title'];?> completa
<br>Assistir <?php echo $row['title'];?> completo
<br><?php echo $row['title'];?> Full Eng Sub
<br><?php echo $row['title'];?> <?php echo date('Y', strtotime($row['release_date']));?> Full hd quality
<br><?php echo $row['title'];?> <?php echo date('Y', strtotime($row['release_date']));?> Full Eng Subtitle
<br><?php echo $row['title'];?> <?php echo date('Y', strtotime($row['release_date']));?> Full Eng Dubbed
<br>Watch <?php echo $row['title'];?> <?php echo date('Y', strtotime($row['release_date']));?> Full Online
<br><?php echo $row['title'];?> Full Movie free
<br><?php echo $row['title'];?> Full Movie download hd
<br><?php echo $row['title'];?> Full Movie free download
<br><?php echo $row['title'];?> Full Movie hd
<br><?php echo $row['title'];?> Full Movie online free no download
<br><?php echo $row['title'];?> Full Movie watch online free
<br><?php echo $row['title'];?> Full Movie download
<br><?php echo $row['title'];?> <?php echo date('Y', strtotime($row['release_date']));?> Full Movie
<br><?php echo $row['title'];?> <?php echo date('Y', strtotime($row['release_date']));?> Online
<br><?php echo $row['title'];?> <?php echo date('Y', strtotime($row['release_date']));?> Watch Online
<br><?php echo $row['title'];?> <?php echo date('Y', strtotime($row['release_date']));?> streaming
<br><?php echo $row['title'];?> Película Completa
<br><?php echo $row['title'];?> Full Movie in English
<br><?php echo $row['title'];?> Full Movie download
<br><?php echo $row['title'];?> <?php echo date('Y', strtotime($row['release_date']));?> Full Movie
<br><?php echo $row['title'];?> <?php echo date('Y', strtotime($row['release_date']));?> Online
<br><?php echo $row['title'];?> <?php echo date('Y', strtotime($row['release_date']));?> Watch Online
<br><?php echo $row['title'];?> teljes film magyarul
<br><?php echo $row['title'];?> <?php echo date('Y', strtotime($row['release_date']));?> streaming
<br><?php echo $row['title'];?> <?php echo date('Y', strtotime($row['release_date']));?> movie drama
<br><?php echo $row['title'];?> ganzer film deutsch
<br><?php echo $row['title'];?> Full Movie free
<br><?php echo $row['title'];?> Full Movie free online
<br><?php echo $row['title'];?> Full Movie online
<br><?php echo $row['title'];?> film complet en français
<br><?php echo $row['title'];?> filme completo legendado em portugues
<br><?php echo $row['title'];?> Full Movie <?php echo date('Y', strtotime($row['release_date']));?>
<br><?php echo $row['title'];?> Full Movie download
<br>watch <?php echo $row['title'];?> Full Movie
<br><?php echo $row['title'];?> pelicula completa en español
<br><?php echo $row['title'];?> Full Movie adventure
<br><?php echo $row['title'];?> movie cast
is there a <?php echo $row['title'];?> movie
<br><?php echo $row['title'];?> Full Movie online free
<br><?php echo $row['title'];?> Full Movie free download
<br><?php echo $row['title'];?> Full Movie download mp4
<br><?php echo $row['title'];?> celý film
<br><?php echo $row['title'];?> free movie download
<br><?php echo $row['title'];?> movie download netnaija
<br><?php echo $row['title'];?> first movie
<br>watch <?php echo $row['title'];?> Full Movie online free
<br><?php echo $row['title'];?> movie
<br><?php echo $row['title'];?> original movie
<br><?php echo $row['title'];?> movie online
<br><?php echo $row['title'];?> movie rating
<br><?php echo $row['title'];?> movie release date
<br><?php echo $row['title'];?> movie release
<br><?php echo $row['title'];?> movie wiki
<br><?php echo $row['title'];?> watch movie HD
<br><?php echo $row['title'];?> Full Movie youtube
<br><?php echo $row['title'];?> movie <?php echo date('Y', strtotime($row['release_date']));?>
<br>will there be a <?php echo $row['title'];?>
is there going to be a <?php echo $row['title'];?> <?php echo date('Y', strtotime($row['release_date']));?>
<br><?php echo $row['title'];?> Full Movie Free
<br><?php echo $row['title'];?> Full Movie download
<br><?php echo $row['title'];?> Full Movie free online
<br><?php echo $row['title'];?> Full Movie 123movies
<br><?php echo $row['title'];?> Full Movie online
<br><?php echo $row['title'];?> Full Movie youtube
<br><?php echo $row['title'];?> peninsula
<br><?php echo $row['title'];?> netflix
<br><?php echo $row['title'];?> download
   </td>
   </tr>
                              </tbody>
                           </table>
                           <button id="export" style=" color: black; ">Export</button>
                           <script>
const toCsv = function (table) {
    // Query all rows
    const rows = table.querySelectorAll('tr');

    return [].slice
        .call(rows)
        .map(function (row) {
            // Query all cells
            const cells = row.querySelectorAll('th,td');
            return [].slice
                .call(cells)
                .map(function (cell) {
                    return cell.textContent;
                })
                .join(',');
        })
        .join('\n');
};
const download = function (text, fileName) {
    const link = document.createElement('a');
    link.setAttribute('href', `data:text/csv;charset=utf-8,${encodeURIComponent(text)}`);
    link.setAttribute('download', fileName);

    link.style.display = 'none';
    document.body.appendChild(link);

    link.click();

    document.body.removeChild(link);
};
const table = document.getElementById('exportMe');
const exportBtn = document.getElementById('export');

exportBtn.addEventListener('click', function () {
    // Export to csv
    const csv = toCsv(table);

    // Download it
    download(csv, 'deskripsi-<?php echo $row['id'];?>.csv');
});
</script>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
      <?php include('footer.php');?>