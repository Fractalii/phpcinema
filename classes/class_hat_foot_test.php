<?php
class hat_oot{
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