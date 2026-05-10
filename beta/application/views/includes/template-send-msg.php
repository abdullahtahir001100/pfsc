<!DOCTYPE html>
<html>
	<head>
		<title><?= $email_subject; ?></title>
		<meta charset="utf-8" />
		<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" />
	</head>
	<body>
		<?php $encoded_id = doEncode($mem_data['id'])?>
		<table width="650" cellspacing="0" cellpadding="0" style="font-family:Arial; font-size:15px; color:#333; margin:0 auto;border:0">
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
					<td style="background:#fafafa; padding:15px; border:1px solid #eee">
						<table width="100%" cellspacing="0" cellpadding="0" style="background:#fff;padding:5px 0;border:1px solid #eee">
							<tbody>
								<tr>
									<td colspan="2" style="padding:10px 15px; font-size:15px;">
										<?= $email_body?>
									</td>
								</tr>
								<tr>
									<td width="80" style="padding:10px 15px">
										<img src="<?= get_image_src($mem_data['image'], '50', true)?>" width="70" />
									</td>
									<td style="padding:10px 15px">
										<strong>
											<?= $mem_data['sender_fname']?>
											says:
										</strong>
										<div style="padding:10px 15px"><?= $mem_data['msg']?></div>
									</td>
								</tr>
								<tr>
									<td colspan="2" style="padding:10px 15px">
										<a href="<?= site_url('messages/'.$encoded_id)?>" style="display:inline-block;font-size: 13px;padding: 12px 20px;border-radius:5px;background:#27aae1;color:#fff;text-decoration:none">Reply Now</a>
									</td>
								</tr>
							</tbody>
						</table>
					</td>
				</tr>
				<tr>
					<td style="background:#27aae1;color:#fff;padding:15px;font-size:12px;line-height:1.6">
						<p>Remember, all services booked through PFSC are covered by PFSC's Terms of Service and include the PFSC Guarantee , 24/7 support, and a reservation protection. If you need help or want to make changes to your booking, contact our Support team.</p>
					</td>
				</tr>
				<tr>
					<td style="background:#ea1f66;color:#fff;padding:15px;font-size:12px;line-height:1.6;text-align:center">
						Don't want to be emailed when you get a new message or request?
						<br />
						Change your <a href="<?= site_url('notification-settings') ?>" style="color:#fff">notification preferences</a>.
					</td>
				</tr>
				<tr>
					<td style="background:#2f2f2f;color:#fff;font-size:12px;padding:15px;text-align:center">
						Copyright ©
						<?= $site_settings->site_copyright?>
						<a href="<?= site_url()?>" style="color: #2cb1ff; text-decoration: none;"> <?= $site_settings->site_name?></a>.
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
