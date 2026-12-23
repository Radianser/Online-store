<!DOCTYPE html>
<html lang="ru-RU">
	<head>
		<meta charset="utf-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <meta name="theme-color" content="#FFFFFF"/>
		<meta name="description" content="<?= $description ?>" />
		<link rel="icon" href="/project/build/icons/favicon_32.png" type="image/png" sizes="32x32">
		<link rel="apple-touch-icon" href="/project/build/icons/favicon_114.png" type="image/png" sizes="114x114"> 
		<link rel="apple-touch-icon" href="/project/build/icons/favicon_180.png" type="image/png" sizes="180x180">
		<link rel="icon" href="/project/build/icons/favicon_192.png" type="image/png" sizes="192x192">
		<link rel="icon" href="/project/build/icons/favicon_256.png" type="image/png" sizes="256x256">
		<link rel="icon" href="/project/build/icons/favicon_384.png" type="image/png" sizes="384x384">
		<link rel="icon" href="/project/build/icons/favicon_512.png" type="image/png" sizes="512x512">
		<link rel="manifest" href="/manifest.webmanifest">
		<link rel="stylesheet" href="/project/build/style.css">
		<title><?= $title ?></title>
		<!-- <script src="https://cdn.tailwindcss.com"></script> -->
	</head>
	<body>
		<div id="app"></div>
		<script> window.data = <?= json_encode($data) ?> </script>
		<?//= $content ?>
		<!-- надо прописывать хэш -->
		<script src="/project/build/app.js"></script>
	</body>
</html>