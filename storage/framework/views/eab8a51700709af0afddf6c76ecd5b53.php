<!DOCTYPE html>
<html>
<head>
	<title><?php echo app('translator')->get('Email Details'); ?></title>
	<style>
		.info{
			margin-top: 40px;
		    margin-left: 40px;
		    margin-bottom: 25px;
		}
		p{
			margin: 0;
			margin-bottom: 10px;
		}
		h4{
			margin: 0;
			margin-bottom: 10px;
		}
	</style>
</head>
<body>
	<?php echo $email->message ?>
</body>
</html>
<?php /**PATH D:\soudi-project\v2\takhlas\resources\views\admin\reports\email_details.blade.php ENDPATH**/ ?>