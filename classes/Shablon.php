------------------------  class_baza.php ----------------
<?php
class baza{
  const USERNAME="???";
  const PASSWORD="???";
  const DBNAME="???";
  const SERVER="???";

function __construct(){
  if($mysqli=new mysqli(self::SERVER, self::USERNAME,
                        self::PASSWORD, self::DBNAME)){
	$this->connection=$mysqli;
  }//then
  else{
	echo "Не удается соединиться с сервером MySQL";
	exit;
  }//if

}//__construct

function _destruct(){
  $this->connection->close();
}//_destruct
}
?>
------------------------  class_otsenki.php ----------------
<?php
class otsenki extends baza{
 function otsenki_list(){
  $spisok=array();
  $quest="SELECT * FROM `otsenki` order by `idpredmet`"; 
  if($result=$this->connection->query($quest)){
    while($row=$result->fetch_assoc()){
	$dop=array(ido=>$row['ido'],idpredmet=>$row['idpredmet'],idst=>$row['idst'],idmark=>$row['idmark']);
         $spisok[]=$dop;
    }//while
    $result->close();
  }//if
  else{
	echo "otsenki_list-- запрос составлен неверно<br />
         $quest<br />";
  } 
  return($spisok);
 }//otsenki_list

}//class
?>
------------------------  class_hat_foot.php ----------------
<?php
class hat_foot{
  public $title="Электронная ведомость";
  function adm_hat($lnk){	echo "<html>\n<head>\n	<link rel='stylesheet' type='text/css' href='mycss.css' />
  <meta http-equiv='Content-Type' content='text/html; charset=windows-1251' /> ";	
    $pages=array("Главная","Группы","Преподаватели","Предметы","Виды оценок");	
    $links=array("main.php?page2=1&semestr=I&cours=4","groups.php","prepod.php","predmet.php","typemark.php"); 
    echo "<title> $this->title </title>\n
</head>\n<body>";

	       echo "<div id=div_head>
           Электронная ведомость
       </div>
       <div><img style='width:1316px' src='Collage.jpg' /></div>
       <div id=div_exit><a href='index.php'>выход</a></div>";
         echo "<div class='class_menu1'>";
         for($i=0;$i<count($pages);$i++){	//Вывод меню!
	  
           if($links[$i]==$lnk){
	    echo "<a class='class_menu2'";
			}//if
			else {
				echo "<a class='class_menu1'";
			}
           echo "' href='".$links[$i]."'>".$pages[$i]."</a> &nbsp; &nbsp; ";
		}//for
         
        echo "</div>";
  }//adm_hat

  function hat($famillog){
	echo "<html>\n<head>\n	<link rel='stylesheet' type='text/css' href='mycss.css' />";
    echo "<title> $this->title </title>\n
          </head>\n<body>";

	echo "<div id=div_head>
           Электронная ведомость
       </div>
       <div><img style='width:1316px' src='Collage.jpg' /></div>
       <div id=div_exit><a href='index.php'>выход</a></div>";
	   echo "<div style='background-color:#ffaaaa;padding:5px;clear:both;margin-bottom:20px'>";
    if( $_SESSION['user']>=1 ){
      echo "<div align='left'>";
      echo "<a href='index.php'>выход</a></div>";
    }//if
    echo "<div align=right><dob style='color:red'><dob1 style='font-size:230%'><priv1 style='font-family:verdana'>Добро пожаловать на форму входа в пользовательскую часть, </priv1></dob1></dob>".$famillog."</div>";
  }

  function footer(){
  //  $size=getimagesize('footer.GIF');
    echo "<p style='text-align:center'><img src='Menshikov.jpg' width='50%' /></p>\n
          </body>\n</html>";
  } 
}
?>

?>------------------------  index.php (в папке admin) ----------------
<?php
session_start();
if(isset($_SESSION['admin']))
  unset($_SESSION['admin']);
	if(isset($_POST['ok']))
{
  if(( $_POST['nm']=='admin' )  
      && md5($_POST['pas'])=='202cb962ac59075b964b07152d234b70' )
  	{
	    $_SESSION['admin']='admin';
	    header("location:main.php?page2=1&semestr=I&cours=4");
  	}	
  	else
            echo "Неверный логин/пароль";
}
echo "<html><head><link rel='stylesheet' type='text/css' href='mycss.css'></head>";
echo "<body><FORM id=form_main METHOD=POST>
логин <INPUT class=user TYPE=TEXT name=nm><BR>
пароль <INPUT TYPE=PASSWORD name=pas><BR>
<INPUT id=button_main TYPE=SUBMIT name=ok value='Ввод'><BR><BR><BR>
</FORM><a href='../index.php'>Пользовательский раздел</a></body></html>";
?>
------------------------  otsenki.php ----------------
<?php

session_start();
echo "<HTML><HEAD><TITLE>otsenki!</TITLE></HEAD>
        <BODY>";

if(!isset($_SESSION['admin'])){
      echo "<script>
    location.replace('index.php');
    </script>";
}

function __autoload($class){
  include("../class_".$class.".php");
}

$page=new hat_foot;
$page->adm_hat('otsenki.php');

$t=new otsenki;
$otsenki_list=$t->otsenki_list();

echo "<table border><caption>Оценки</caption>";
echo "<tr id=tr>
	<td>ido
	</td>
	<td>idpredmet
	</td>
	<td>idst
	</td>
	<td>idmark
	</td>";
 for($i=0; $i<count($otsenki_list); $i++){
   $el=$otsenki_list[$i];
   echo "<tr>
           <td>".$el['ido']."
           </td>
	   <td>".$el['idpredmet']."
           </td>
	   <td>".$el['idst']."
           </td>
	   <td>".$el['idmark']."
           </td>
         </tr>";
 }//for 	   
echo "</table>";

$page->footer();

echo "</BODY>
</HTML>";
?>
