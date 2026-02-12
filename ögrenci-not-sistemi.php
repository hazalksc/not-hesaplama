<?php
$sonucyazdırma="";

function orthesapla($not1,$not2,$vizeoran,$finaloran){
    $sonuc=($not1*($vizeoran/100))+($not2*($finaloran/100));
    return $sonuc;
}
if(
    // isset($_GET['ad']) && 
    isset($_GET['not1']) && 
    isset($_GET['not2']) &&
    isset($_GET['vizeoran']) && 
    isset($_GET['finaloran']) && 
    isset($_GET['gecmenotu']) 
    ){
// $ad=(float)$_GET['ad'];
$not1=(float)$_GET['not1'];
$not2=(float)$_GET['not2'];
$vizeoran=(float)$_GET['vizeoran'];
$finaloran=(float)$_GET['finaloran'];
$gecmenotu=(float)$_GET['gecmenotu'];
$sonucyazdırma=orthesapla($not1,$not2,$vizeoran,$finaloran,$gecmenotu);
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Öğrenci Not Hesaplama</title>
    <style>
body{
    background-color:#0000f
}
.kutu-genel{
    margin: auto;
    border: 5px solid;
    border-color: plum;
    height: 320px;
    width: 200px;
    margin-top: 150px;
    border-radius: 10px;
}
.kutu{
    padding: 5px;
}
/* .form{
    margin-top: 10px;
    margin-left: 35px;
} */
div form button {
    background-color: plum;
    margin-top: 10px;
}
div form button a{
    text-decoration: none
}
</style>
</head>
<body>
    

<div class="kutu-genel">
   <div class="kutu">
    <form action="" method="GET">
     <!-- Lütfen adınızı giriniz.   <input type="text" name="ad"><br> -->
     Lütfen vize notunuzu giriniz.   <input type="number" name="not1"> <br>
     Lütfen final notunuzu giriniz. <input type="number" name="not2"> <br>
     Vize oranı <input type="number" name="vizeoran"><br>
     Final oranı <input type="number" name="finaloran"><br>
     Dersi geçmek için gerekli olan geçme notu <input type="number" name="gecmenotu"><br>
     <button>HESAPLA</button>
     </form>
     <?php if($sonucyazdırma!=""):?><br>
       Ortalamanız <?php echo $sonucyazdırma; ?>
       <?php if($sonucyazdırma>$gecmenotu)
    echo " Geçtiniz.";
else
 {echo " Kaldınız.";}
?>
<?php endif; ?>
    </div>

</div>
















</body>
</html>