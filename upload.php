<?php

require_once __DIR__ . '/vendor/autoload.php';

use Verot\Upload\Upload;

$uploadDir = 'uploads/';
$thumbDir  = 'uploads/thumbs/';

if (!empty($_FILES['images']['name'][0])) {

    $monTableau = [];


    foreach ($_FILES['images']['name'] as $key => $value) {

        if ($_FILES['images']['error'][$key] == 0) {

            $file = [
                'name'     => $_FILES['images']['name'][$key],
                'type'     => $_FILES['images']['type'][$key],
                'tmp_name' => $_FILES['images']['tmp_name'][$key],
                'error'    => $_FILES['images']['error'][$key],
                'size'     => $_FILES['images']['size'][$key]
            ];

            $handle = new Upload($file);

            if ($handle->uploaded) {

                // Autoriser uniquement images
                $handle->allowed = ['image/*'];

                // Limite 5MB
                if ($file['size'] > 5 * 1024 * 1024) {
                    echo "Fichier trop volumineux<br>";
                    continue;
                }

                // Renommage unique
                $handle->file_new_name_body = uniqid();

                // Image principale
                $handle->image_resize = true;
                $handle->image_x = 1000;
                $handle->image_ratio_y = true;
                $handle->jpeg_quality = 85;

                $handle->process($uploadDir);

                if ($handle->processed) {
                    $monTableau[] = $handle->file_dst_name;


                    //echo "Image uploadée : " . $handle->file_dst_name . "<br>";

                    

                    // Thumbnail
                    $handle->image_resize = true;
                    $handle->image_x = 250;
                    $handle->image_ratio_y = true;

                    $handle->process($thumbDir);
                    $monTableau2[] = $handle->file_dst_name;


                    $handle->clean();

                } else {
                    echo "Erreur : " . $handle->error . "<br>";
                }
            }
        }
    }
    // affichage

    for($i =0 ; $i < count($monTableau) ; $i++){
        echo $monTableau[$i] . " - ";

        echo count($monTableau) . " --";

    }

    for($i =0 ; $i < count($monTableau2) ; $i++){
        echo $monTableau2[$i] . " - ";

        echo count($monTableau2) . " --";

    }

} else {
    echo "Aucun fichier sélectionné.";
}
