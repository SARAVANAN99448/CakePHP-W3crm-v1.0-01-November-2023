<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="keywords" content="">
	<meta name="author" content="">
	<meta name="robots" content="">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="description" content="W3crm:Customer Relationship Management Admin Bootstrap 5 Template">
	<meta property="og:title" content="W3crm:Customer Relationship Management Admin Bootstrap 5 Template">
	<meta property="og:description" content="W3crm:Customer Relationship Management Admin Bootstrap 5 Template">
	<meta property="og:image" content="https://w3crm.dexignzone.com/xhtml/social-image.png">
	<meta name="format-detection" content="telephone=no">
    <title>W3CRM CakePHP Customer Relationship Management</title>

    <?= $this->Html->meta('icon', 'images/favicon.png', ['type' => '', 'sizes' => '16x16']) ?>

    <?= $this->Html->css('vendor/bootstrap-select/dist/css/bootstrap-select.min.css'); ?>
    <?= $this->Html->css('css/style.css'); ?>

</head>
	<body class="vh-100">
		<div class="authincation h-100">
			<div class="container h-100">
				<div class="row justify-content-center h-100 align-items-center">
                     <?= $this->fetch('content') ?>
				</div>
			</div>
		</div>


        <?= $this->Html->script('vendor/global/global.min.js'); ?>
	    <?= $this->Html->script('vendor/bootstrap-select/dist/js/bootstrap-select.min.js'); ?>
        <?= $this->Html->script('js/custom.js'); ?>
        <?= $this->Html->script('js/deznav-init.js'); ?> 
        <?= $this->Html->script('js/demo.js'); ?>
        <?= $this->Html->script('js/styleSwitcher.js'); ?>
	</body>
</html>	