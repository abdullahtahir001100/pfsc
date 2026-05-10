<!doctype html>
<html>
<head>
	<title><?= $email_subject; ?></title>
	<meta charset="utf-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" />
</head>
<body>
	<table width="650" cellspacing="0" cellpadding="0" style="font-family:Arial;font-size:14px;color:#333;margin:0 auto;border:0">
		<tbody>
			<tr>
				<td>
					<table width="100%" cellspacing="0" cellpadding="0" style="padding:20px 0;border:0">
						<tbody>
							<tr>
								<td>
									<a href="<?= base_url(); ?>" target="_blank" style="display:block;width:220px;">
										<img src="<?= SITE_IMAGES.'/images/'.$site_settings->site_logo.'?v-'.$site_settings->site_version?>" alt="<?= $site_settings->site_name?> Logo" style="display:block;width:100%" />
									</a>
								</td>
								<td valign="top" style="font-size:12px;text-align:right">
									<strong><?= date("h:i a"); ?></strong>
                                    <br />
                                    <strong><?= date("m/d/Y"); ?><br></strong>
								</td>
							</tr>
						</tbody>
					</table>
				</td>
			</tr>
			<tr>
				<td style="background: url(<?= base_url('assets/images/adorable-1866531_1920.jpg')?>); height: 250px;background-repeat: no-repeat;background-position: center;background-size: cover;">
					<strong style="display: block; text-align:center; font-family:fantasy; font-size:42px;padding: 0px 150px; line-height: 52px; color:#fff; text-shadow: 2px 2px 1px rgb(0 0 0 / 0.5);">How To Book The Perfect Pet Sitter</strong>
				</td>
			</tr>
			<tr>
				<td>
					<table width="100%" cellspacing="0" cellpadding="0" border="0">
						<tbody>
							<tr>
								<td style="padding:10px; background: #fafafa;">
									<table width="100%" cellspacing="0" cellpadding="0" border="0" style="padding:15px; background: #fff; border: 1px solid #eee;">
										<tbody>
											<tr style="background:#26a8df;">
												<td style="padding: 20px 10px;font-size: 16px;text-align: center;color: #fff;">Get an amazing <?= $site_settings->site_name?> sitter or dog walker in three simple steps.</td>
											</tr>
											<tr>
												<td style="padding:15px; font-size:15px;">
													<?= $email_body?>
												</td>
											</tr>
											<tr>
												<td style="padding:0 15px 15px; text-align: center;">
													<a href="<?= site_url('search')?>" style="font-size: 14px; padding: 10px 20px; border-radius: 5px; background: #ea1f66; color: #fff; text-decoration: none;">Search Sitters</a>
												</td>
											</tr>
										</tbody>
									</table>
								</td>
							</tr>
						</tbody>
					</table>
				</td>
			</tr>
			<tr>
				<td style="background:#2f2f2f;color:#fff;font-size:12px;padding:15px;text-align:center">
					Copyright ©
					<?= $site_settings->site_copyright?>
					<a href="<?=site_url()?>" style="color: #2cb1ff; text-decoration: none;"> <?= $site_settings->site_name?></a>.
					<br>
                    <?php if($site_settings->site_facebook != ''):?>
                        <a href="<?= $site_settings->site_facebook ?>" style="display:inline-block;margin-top:5px">
                            <img src="<?= base_url('assets/images/social-facebook.png')?>" style="width: 26px; height: 26px" alt="">
                        </a>
                    <?php endif?>
                    <?php if($site_settings->site_twitter != ''):?>
                        <a href="<?= $site_settings->site_twitter ?>" style="display:inline-block;margin-top:5px">
                            <img src="<?= base_url('assets/images/social-twitter.png')?>" style="width: 26px; height: 26px" alt="">
                        </a>
                    <?php endif?>
                    <?php if($site_settings->site_instagram != ''):?>
                        <a href="<?= $site_settings->site_instagram ?>" style="display:inline-block;margin-top:5px">
                            <img src="<?= base_url('assets/images/social-instagram.png')?>" style="width: 26px; height: 26px" alt="">
                        </a>
                    <?php endif?>
                    <?php if($site_settings->site_youtube != ''):?>
                        <a href="<?= $site_settings->site_youtube ?>" style="display:inline-block;margin-top:5px">
                            <img src="<?= base_url('assets/images/social-youtube.png')?>" style="width: 26px; height: 26px" alt="">
                        </a>
                    <?php endif?>
				</td>
			</tr>
		</tbody>
	</table>
</body>
</html>