<?php
    //Fichero en el que deseamos guardar el resultado
    $fp = fopen("archivo.txt","w");
    
    //imagen que queremos leer (hay que tener gd.lib instalada y activa)
    $img = imagecreatefromjpeg("yo.jpeg");
    
    //Obtenemos el tamaño 
    $w = imagesx($img); //ancho
    $h = imagesy($img); //alto
 
    for($y = 0; $y < $h; $y++) {
        for($x = 0; $x < $w; $x++) {// como las letras son mas altas que 
        //anchas pues por eso ponemos + 4 en vez de +5
            $rgb = imagecolorat($img, $x, $y);
            
            //Valor de las componentes RGB de cada pixel
            $r = $rgb >> 16;
            $g = $rgb >> 8 & 255;
            $b = $rgb & 255;

            //Elegir el caracter según la luminosidad del pixel y escribir en el fichero

            $luminosidad = $r*0.3 + $g*0.6 + $b*0.1;

            if ($luminosidad>200){
                $letra = " ";
            
            } elseif ($luminosidad<=200 & $luminosidad>150){
                $letra = "-";                
            
            } elseif ($luminosidad<=150 & $luminosidad>100){
                $letra = "a";                
            } elseif ($luminosidad<=100 & $luminosidad>50){
                $letra = "g";                
            } elseif($luminosidad<50){
                $letra = "@";
            }
            
           fwrite($fp, $letra);
            
        }
        fwrite($fp, "\n");
    }

    fclose($fp);
?>