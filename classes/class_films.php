<?php
class films extends baza{
    function films_list(){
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
    }

}//class
?>