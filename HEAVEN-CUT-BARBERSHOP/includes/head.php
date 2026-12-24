<?php
// Variabel: $judul (judul tab), $base_url
if (!isset($base_url)) $base_url = '';
?>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title><?= e($judul) ?></title>
<link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Inter:wght@400;600&display=swap" rel="stylesheet" />
<link rel="stylesheet" href="<?= $base_url ?>assets/css/style.css?v=3" />