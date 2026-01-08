<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?><!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<title>Welcome to CodeIgniter</title>

	<style type="text/css">
	:root{ --text-primary:#111827; --text-secondary:rgba(0,0,0,0.6); --accent:#ff6b9d; --bg:#f3f4f6; }
	::selection { background-color: var(--accent); color: white; }
	::-moz-selection { background-color: var(--accent); color: white; }

	body {
		background-color: var(--bg);
		margin: 40px;
		font: 15px/22px Inter, Helvetica, Arial, sans-serif;
		color: var(--text-primary);
	}

	a { color: var(--accent); text-decoration: none; }
	a:hover { color: #ff8fab; }

	h1 {
		color: var(--text-primary);
		font-size: 28px;
		font-weight: 700;
		margin: 0 0 12px 0;
		padding-bottom: 6px;
		border-bottom: 1px solid rgba(0,0,0,0.06);
	}

	code {
		font-family: Consolas, Monaco, Courier New, Courier, monospace;
		font-size: 13px;
		background-color: #f8fafc;
		border: 1px solid rgba(0,0,0,0.06);
		color: #0f172a;
		display: block;
		margin: 14px 0;
		padding: 12px 10px;
		border-radius: 8px;
	}

	#body { margin: 0 15px; min-height: 96px; }

	p { margin: 0 0 12px; }
	p.lead-contrast { color: rgba(0,0,0,0.72); font-size: 1.05rem; }

	p.footer {
		text-align: right;
		font-size: 12px;
		border-top: 1px solid rgba(0,0,0,0.06);
		line-height: 32px;
		padding: 0 10px 0 10px;
		margin: 20px 0 0 0;
		color: var(--text-secondary);
	}

	#container {
		margin: 10px;
		border: 1px solid rgba(0,0,0,0.06);
		box-shadow: 0 6px 18px rgba(16,24,40,0.04);
		border-radius: 12px;
		padding: 22px;
		background: #fff;
	}

	/* CTA buttons matching header styles */
	.btn-primary-custom { background: linear-gradient(135deg, #ff6b9d 0%, #ff8fab 100%); color: #fff; padding: 0.6rem 1.1rem; border-radius: 10px; border: none; font-weight:600; box-shadow: 0 10px 30px rgba(255,107,157,0.12); }
	.btn-outline-custom { background: transparent; color: var(--text-primary); border: 1px solid rgba(0,0,0,0.08); padding: 0.5rem 0.9rem; border-radius: 10px; }

	.cta-row { margin-top: 18px; display:flex; gap:12px; align-items:center; }
	</style>
</head>
<body>

<div id="container">
	<h1>Welcome to CodeIgniter!</h1>

	<div id="body">
		<p>The page you are looking at is being generated dynamically by CodeIgniter.</p>

		<p class="lead-contrast">If you would like to edit this page you'll find it located at:</p>
		<code>application/views/welcome_message.php</code>

		<p>The corresponding controller for this page is found at:</p>
		<code>application/controllers/Welcome.php</code>

		<p>If you are exploring CodeIgniter for the very first time, you should start by reading the <a href="userguide3/">User Guide</a>.</p>

		<div class="cta-row">
			<a href="<?= base_url('auth/register'); ?>" class="btn-primary-custom">Get Started — Daftar</a>
			<a href="userguide3/" class="btn-outline-custom">View User Guide</a>
		</div>
	</div>

	<p class="footer">Page rendered in <strong>{elapsed_time}</strong> seconds. <?php echo  (ENVIRONMENT === 'development') ?  'CodeIgniter Version <strong>' . CI_VERSION . '</strong>' : '' ?></p>
</div>

</body>
<style>
	:root {
		--bg: #ffffff;
		--card: #ffffff;
		--muted: rgba(0,0,0,0.6);
		--accent: #ff6b9d;
	}
	body { background: var(--bg); color: #111827; }
	.hero { padding: 4rem 0; }
	.card { background: var(--card); border-radius: 12px; padding: 1.5rem; border: 1px solid rgba(0,0,0,0.06); box-shadow: 0 8px 20px rgba(16,24,40,0.04); }
	.muted { color: var(--muted); }
	.btn-outline-custom { border: 1px solid rgba(0,0,0,0.06); color: var(--text-primary); background: transparent; }
	.btn-primary { background: var(--accent); border: none; color: #fff; }
</style>
