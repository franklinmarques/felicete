<?php

if (!function_exists('d')) {
    function d(...$vars)
    {
        echo '<pre>';
        foreach ($vars as $v) {
            var_dump($v);
        }
        echo '</pre>';
    }
}

if (!function_exists('dd')) {
    function dd(...$vars)
    {
        d(...$vars);
        exit;
    }
}

if (!function_exists('slug')) {
    function slug($title, $separator = '-', $language = 'en'): string
    {
        $path_parts = pathinfo($title);
        $title = $path_parts['filename'] ?? $title;

//        $title = $language ? static::ascii($title, $language) : $title;

        // Convert all dashes/underscores into separator
        $flip = $separator === '-' ? '_' : '-';

        $title = preg_replace('![' . preg_quote($flip) . ']+!u', $separator, $title);

        // Replace @ with the word 'at'
        $title = str_replace('@', $separator . 'at' . $separator, $title);

        // Remove all characters that are not the separator, letters, numbers, or whitespace.
        $title = preg_replace('![^' . preg_quote($separator) . '\pL\pN\s]+!u', '', mb_strtolower($title, 'UTF-8'));

        // Replace all separator characters and whitespace by a single separator
        $title = preg_replace('![' . preg_quote($separator) . '\s]+!u', $separator, $title);

        $title = implode('.', array_filter([$title, $path_parts['extension'] ?? null]));

        return trim($title, $separator);
    }
}

if (!function_exists('removeCaracterEspecial')) {
    function removeCaracterEspecial(?string $texto, $strtolower = false): ?string
    {
        if (strlen($texto) === 0) {
            return null;
        }
        // convert special characters to entities
        $texto = htmlentities($texto, ENT_NOQUOTES, 'UTF-8');
        // removes entity suffixes, leaving only un-accented characters
//        $texto = preg_replace('~&([A-Za-z])(?:acute|cedil|circ|grave|orn|ring|slash|th|tilde|uml);~', '$1', $texto);
//        $texto = preg_replace('~&([A-Za-z]{2})(?:lig);~', '$1', $texto);

//        var_dump($texto . 'x');exit;
        // replace non letter or digits by -
//        $texto = preg_replace('~[^\p{L}\p{N}]+~u', '-', $texto);

        //desconvertendo do padrão entitie (tipo á para á)
//        $texto = trim(html_entity_decode($texto));
        //tirando os acentos
//        $texto = preg_replace('/[áãàâªäåæ]/', 'a', $texto);
//        $texto = preg_replace('/[ÁÃÀÂªÄÅÆ]/', 'A', 'Área Administrativa');
        $texto = str_replace(['Á', 'Ã', 'À', 'Â', 'ª', 'Ä', 'Å', 'Æ',], 'A', strval($texto));


        $texto = preg_replace('/[éêèęėēë]/', 'e', $texto);
        $texto = preg_replace('/[ÉÊÈĘĖĒË]/', 'E', $texto);
        $texto = preg_replace('/[íîìïįī]/', 'i', $texto);
        $texto = preg_replace('/[ÍÎÌÏĮĪ]/', 'I', $texto);
        $texto = preg_replace('/[óõôòºöœøō]/', 'o', $texto);
        $texto = preg_replace('/[ÓÕÔÒºÖŒØŌ]/', 'O', $texto);
        $texto = preg_replace('/[úüùûū]/', 'u', $texto);
        $texto = preg_replace('/[ÚÜÙÛŪ]/', 'U', $texto);
        //parte que tira o cedilha e o ñ
        $texto = preg_replace('/[ç]/', 'c', $texto);
        $texto = preg_replace('/[Ç]/', 'C', $texto);
        $texto = preg_replace('/[ñ]/', 'n', $texto);
        $texto = preg_replace('/[Ñ]/', 'N', $texto);
        //tirando outros caracteres invalidos
        $texto = preg_replace('/[^a-z0-9\-]/i', '', $texto);
        //tirando espaços
        $texto = str_replace(' ', '-', $texto);
        //trocando duplo espaço (hifen) por 1 hifen só
        $texto = str_replace('--', '-', $texto);
        $texto = str_replace('{', '', $texto);
        $texto = str_replace('}', '', $texto);
        $texto = str_replace('[', '', $texto);
        $texto = str_replace(']', '', $texto);
        $texto = str_replace('/', '', $texto);
        if ($strtolower) {
            return strtolower($texto);
        }
        return $texto;
    }
}
