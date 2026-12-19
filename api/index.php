<?php
/* cerificate
 * ~ certificate builder
 * authored by 9r3i
 * https://github.com/9r3i/cerificate
 * first ideas at july 4th 2018 (oltest app)
 * cloned from github releases assets:
   - https://github.com/9r3i/bucket/releases/download/www/oltest.zip
 * started at december 18th 2026
 */

/* set time limit */
@set_time_limit(90);

/* access control - to allow the access via ajax */
header('Access-Control-Allow-Origin: *'); // allow origin
header('Access-Control-Request-Method: POST, GET, OPTIONS'); // request method
header('Access-Control-Request-Headers: X-PINGOTHER, Content-Type'); // request header
header('Access-Control-Max-Age: 86400'); // max age (24 hours)
header('Access-Control-Allow-Credentials: true'); // allow credentials

/* set content type of response header */
header('Content-Type: text/plain;charset=utf-8;');

/* checking options */
if(isset($_SERVER['REQUEST_METHOD'])&&strtoupper($_SERVER['REQUEST_METHOD'])=='OPTIONS'){
  header('Content-Language: en-US');
  header('Content-Encoding: gzip');
  header('Content-Length: 0');
  header('Vary: Accept-Encoding, Origin');
  header('HTTP/1.1 200 OK');
  exit;
}

/* set default timezone */
$timezones=DateTimeZone::listIdentifiers();
$timezone=isset($_GET['timezone'])&&in_array($_GET['timezone'])
  ?$_GET['timezone']:'Asia/Jakarta';
date_default_timezone_set($timezone);

/* ---------- testing ---------- *
$client_id='376';
$client_name='Luthfie Al Anshary';
$serial='ALX-2026';
$topic_name='Test For The Best';
$grade='B';
$score='90';

$witness='In witness there of the following have affixed their signatures and PT. Human Capital International official mark.';

$test=generateCertificate($client_id,$client_name,$serial,$topic_name,$grade,$score);
var_dump($test);
//*/



/* ----- helper functions ----- */

/* generate certificate - require function certificateImage */
function generateCertificate($client_id,$client_name,$serial,$topic_name,$grade,$score){
  /* set requirements */
  $data=[
    /* parameters */
    'certify'=>'This is to certify that',
    'complete'=>'Has successfully completed the program of',
    'witness'=>'In witness there of the following have affixed their signatures and PT. Human Capital International official mark.',
    'client'=>$client_name,
    'trainer'=>'Jack Alenzo',
    'position'=>'CEO of PT. Human Capital International',
    'withScore'=>false,
    'date'=>'Jakarta, '.date('F jS, Y'),
    'topic'=>$topic_name,
    'grade'=>$grade,
    'score'=>$score,
    'serial'=>'OLTEST/'.strtoupper($serial).'/'.strtoupper(date('M-Y')).'/'.$client_id,
    /* default */
    'logo'=>__DIR__.'/default/_logo.png',
    'sign'=>__DIR__.'/default/_sign.png',
    'stamp'=>__DIR__.'/default/_stamp.png',
    /* static basic */
    'watermark'=>__DIR__.'/default/_watermark.png',
    'board'=>__DIR__.'/default/_board.png',
    'blank'=>__DIR__.'/default/_blank.jpg',
    /* static fonts */
    'font_berlin'=>__DIR__.'/fonts/berlin-sans-fb.ttf',
    'font_monotype'=>__DIR__.'/fonts/monotype.ttf',
    'font_book'=>__DIR__.'/fonts/book-antiqua-italic.ttf',
    'font_calibri_bold'=>__DIR__.'/fonts/calibri-bold.ttf',
    'font_consola'=>__DIR__.'/fonts/consola.ttf',
    'font_tahoma'=>__DIR__.'/fonts/tahoma.ttf',
    'font_segoeuil'=>__DIR__.'/fonts/segoeuil.ttf',
    /* temporary result file */
    'result'=>__DIR__.'/certified/_'.md5(mt_rand().uniqid()).'.jpg',
  ];
  /* start generating */
  return certificateImage($data);
}


/* ----- stand-alone functions ----- */

/* create certificate -- blank size: 1602 x 1088 */
function certificateImage($data=null){
  if(!is_array($data)){return false;}
  /* check data property */
  $def=[
    'blank','sign','stamp','watermark','board','logo',
    'certify','complete','witness','withScore','grade','score',
    'client','date','topic','serial','trainer','position',
    'font_berlin','font_monotype','font_book',
    'font_calibri_bold','font_consola',
    'font_segoeuil','font_tahoma',
    'result',
  ];
  $error=false;
  foreach($def as $k){
    if(!isset($data[$k])){$error=true;break;}
  }if($error){return false;}
  /* convert data to object */
  $data=(object)$data;
  /* create image from blank */
  $jpg=imagecreatefromjpeg($data->blank);
  $jpgx=imagecreatefromjpeg($data->blank);
  /* set text color to black */
  $color=imagecolorallocate($jpg,0,0,0);
  $white=imagecolorallocate($jpg,255,255,255);
  $red=imagecolorallocate($jpg,255,0,0);
  /* get image blank size */
  $size=getimagesize($data->blank);
  $width=imagesx($jpg);
  $height=imagesy($jpg);
  $ratio=$height/1088;
  /* ----- insert watermark ----- */
  $watermark=imagecreatefrompng($data->watermark);
  imagefilter($watermark,IMG_FILTER_COLORIZE,0,0,0,127);
  imagesetbrush($jpg,$watermark);
  imageline($jpg,round(imagesx($jpg)/2),round(imagesy($jpg)/2),round(imagesx($jpg)/2),round(imagesy($jpg)/2),IMG_COLOR_BRUSHED);
  /* ----- insert certify ----- */
  $ttf=imagettftext($jpgx,32,0,0,round($ratio*317),$color,$data->font_tahoma,$data->certify);
  $left=round((imagesx($jpg)-$ttf[2])/2);
  imagettftext($jpg,32,0,$left,round($ratio*317),$color,$data->font_tahoma,$data->certify);
  /* ----- insert client name ----- */
  $ttf=imagettftext($jpgx,48,0,0,round($ratio*415),$color,$data->font_berlin,$data->client);
  $left=round((imagesx($jpg)-$ttf[2])/2);
  imagettftext($jpg,48,0,$left,round($ratio*415),$color,$data->font_berlin,$data->client);
  /* ----- insert complete ----- */
  $ttf=imagettftext($jpgx,27,0,0,round($ratio*490),$color,$data->font_monotype,$data->complete);
  $left=round((imagesx($jpg)-$ttf[2])/2);
  imagettftext($jpg,27,0,$left,round($ratio*490),$color,$data->font_monotype,$data->complete);
  /* ----- insert date ----- */
  $ttf=imagettftext($jpgx,20,0,0,round($ratio*659),$color,$data->font_monotype,$data->date);
  $left=round((imagesx($jpg)-$ttf[2])/2);
  imagettftext($jpg,20,0,$left,round($ratio*659),$color,$data->font_monotype,$data->date);
  /* ----- insert topic ----- */
  $ttf=imagettftext($jpgx,32,0,0,round($ratio*551),$color,$data->font_book,$data->topic);
  $left=round((imagesx($jpg)-$ttf[2])/2);
  imagettftext($jpg,32,0,$left,round($ratio*551),$color,$data->font_book,$data->topic);
  /* ----- insert witness ----- */
  $ttf=imagettftext($jpgx,20,0,0,round($ratio*606),$color,$data->font_monotype,$data->witness);
  $left=round((imagesx($jpg)-$ttf[2])/2);
  imagettftext($jpg,20,0,$left,round($ratio*606),$color,$data->font_monotype,$data->witness);
  /* ----- with score board ----- */
  if($data->withScore){
    /* ----- insert score board ----- */
    $board=imagecreatefrompng($data->board);
    $boardX=round(imagesx($board)/2)+100;
    $boardY=round(imagesy($board)/2)+round($ratio*683);
    imagesetbrush($jpg,$board);
    imageline($jpg,$boardX,$boardY,$boardX,$boardY,IMG_COLOR_BRUSHED);
    /* ----- insert grade and score ----- */
    $ttf=imagettftext($jpgx,64,0,0,round($ratio*887),$color,$data->font_calibri_bold,$data->grade);
    imagettftext($jpg,64,0,round($boardX-$ttf[2]/2),round($ratio*887),$white,$data->font_calibri_bold,$data->grade);
    $scoreX=191-(strlen($data->score)*10);
    imagettftext($jpg,32,0,$scoreX,round($ratio*937),$white,$data->font_calibri_bold,$data->score);
  }
  /* ----- insert serial ----- */
  $ttf=imagettftext($jpgx,11,0,0,round($ratio*977),$color,$data->font_consola,$data->serial);
  $left=round(imagesx($jpg)-$ttf[2]-100);
  imagettftext($jpg,11,0,$left,round($ratio*977),$color,$data->font_consola,$data->serial);
  /* ----- insert trainer name ----- */
  $ttf=imagettftext($jpgx,24,0,0,round($ratio*889),$color,$data->font_monotype,$data->trainer);
  $left=round((imagesx($jpg)-$ttf[2])/2);
  imagettftext($jpg,24,0,$left,round($ratio*889),$color,$data->font_monotype,$data->trainer);
  /* ----- insert position ----- */
  $ttf=imagettftext($jpgx,18,0,0,round($ratio*935),$color,$data->font_tahoma,$data->position);
  $left=round((imagesx($jpg)-$ttf[2])/2);
  imagettftext($jpg,18,0,$left,round($ratio*935),$color,$data->font_tahoma,$data->position);
  /* ----- insert line ----- */
  $brush=imagecreatetruecolor(3,3);
  imagecolorallocate($brush,0,0,0);
  imagesetbrush($jpg,$brush);
  $start=round(imagesx($jpg)/2)-round($ttf[2]/2)-10;
  $end=round(imagesx($jpg)/2)+round($ttf[2]/2)+10;
  imageline($jpg,$start,round($ratio*905),$end,round($ratio*905),IMG_COLOR_BRUSHED);
  /* ----- insert logo ----- */
  $logo=imagecreatefrompng($data->logo);
  $logoX=round(imagesx($logo)/2)+100;
  $logoY=round(imagesy($logo)/2)+round($ratio*110);
  imagesetbrush($jpg,$logo);
  imageline($jpg,$logoX,$logoY,$logoX,$logoY,IMG_COLOR_BRUSHED);
  /* ----- insert stamp ----- */
  $stamp=imagecreatefrompng($data->stamp);
  imagesetbrush($jpg,$stamp);
  imageline($jpg,round(imagesx($jpg)/2)-111,round($ratio*815),round(imagesx($jpg)/2)-112,round($ratio*814),IMG_COLOR_BRUSHED);
  /* ----- insert trainer sign ----- */
  $sign=imagecreatefrompng($data->sign);
  imagesetbrush($jpg,$sign);
  imageline($jpg,round(imagesx($jpg)/2),round($ratio*815),round(imagesx($jpg)/2),round($ratio*815),IMG_COLOR_BRUSHED);
  /* write result to a file */
  $write=imagejpeg($jpg,$data->result);
  /* get sha1 finger print */
  $sha=sha1_file($data->result);
  /* rename file */
  $result=dirname($data->result).'/'.$sha.'.jpg';
  $rename=@rename($data->result,$result);
  /* return the result */
  return $result;
}
/* evaluate test */
function evaluateTest($q=[],$a=[],&$error=false){
  if(!is_array($q)){
    $error='Question is not array.';
    return false;
  }
  if(!is_array($a)){
    $error='Answer is not array.';
    return false;
  }
  $correct=0;
  $answer=[];$questions=[];
  foreach($q as $k=>$v){$questions[$v['id']]=$v['answer'];}
  foreach($a as $k=>$v){$answer[$v['id']]=$v['answer'];}
  foreach($answer as $k=>$v){
    if(!isset($questions[$k])){$error='Invalid ID '.$k.'.';break;}
    if($questions[$k]==$v){$correct++;}
  }
  if($error){return false;}
  $score=count($a)>0?$correct/count($a)*100:0;
  return round($score);
}
/* get grade */
function grade(int $score=0){
  $grade='F';
  if($score==100){$grade='S';}
  elseif($score<100&&$score>=90){$grade='A';}
  elseif($score<90&&$score>=75){$grade='B';}
  elseif($score<75&&$score>=60){$grade='C';}
  elseif($score<60&&$score>=40){$grade='D';}
  elseif($score<40&&$score>=20){$grade='E';}
  else{$grade='F';}
  return $grade;
}
/* create new ticket code */
function token($r=null){
  $s=is_string($r)?$r:(string)mictrotime(true);
  $s=(string)$s.uniqid().rand();
  return 'T'.strtoupper(substr(base_convert(md5($s),16,10),0,7));
}
/* validate token */
function isValidToken($token,$email){
  return md5(hash('sha256',$email,true))===$token;
}
/* validate email */
function isEmail($e=null){
  return preg_match('/^(([^<>()\[\]\\.,;:\s@"]+(\.[^<>()\[\]\\.,;:\s@"]+)*)|(".+"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/',(string)$e);
}


