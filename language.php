<?php
session_start();

// Default language = English
if (!isset($_SESSION['lang'])) {
    $_SESSION['lang'] = "en";
}

// Change language if user clicks link
if (isset($_GET['lang'])) {
    if ($_GET['lang'] == "ar") {
        $_SESSION['lang'] = "ar";
    } else {
        $_SESSION['lang'] = "en";
    }
}

// Include the language file
if ($_SESSION['lang'] == "ar") {
    include "languages/lang_ar.php";
} else {
    include "languages/lang_en.php";
}

?>
