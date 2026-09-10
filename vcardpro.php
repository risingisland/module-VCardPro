<?php
/**
 * Module Name: VCard Pro
 * Module ID: vcardpro
 * Description: Lists VCard Pro digital business cards with status and a quick edit link.
 * Version: 1.0
 * Default W: 6
 * Default H: 4
 */

if (!defined('IN_GS')) { die('You cannot load this page directly.'); }

// Add $i18n_m for i18n lang files in Modules
$i18n_m = dash_module_i18n('vcardpro');

$uid = 'vcp_' . substr(md5(__FILE__), 0, 6);

$plugin_ok = function_exists('VCardPro_get_cards') && defined('VCardPro_SLUG');
$cards     = [];

if ($plugin_ok) {
	$cards = VCardPro_get_cards();
}
?>

<style>
#<?php echo $uid ?> .vcp-header {
	display: flex;
	align-items: center;
	justify-content: space-between;
	margin-bottom: 8px;
}
#<?php echo $uid ?> .vcp-header h3 { margin: 0; }
#<?php echo $uid ?> .vcp-btn-new {
	display: inline-block;
	background: #4a90d9;
	color: #fff;
	font-size: 12px;
	padding: 4px 10px;
	border-radius: 4px;
	text-decoration: none;
}
#<?php echo $uid ?> .vcp-btn-new:hover { background: #357abd; }
#<?php echo $uid ?> .vcp-table-wrap { max-height: 260px; overflow-y: auto; }
#<?php echo $uid ?> .vcp-table {
	width: 100%;
	border-collapse: collapse;
	font-size: 12px;
}
#<?php echo $uid ?> .vcp-table th {
	text-align: left;
	padding: 5px 8px;
	border-bottom: 2px solid #eee;
	color: #888;
	font-weight: 600;
	white-space: nowrap;
	position: sticky;
	top: 0;
	background: #fff;
}
#<?php echo $uid ?> .vcp-table td {
	padding: 5px 8px;
	border-bottom: 1px solid #f3f3f3;
	vertical-align: middle;
}
#<?php echo $uid ?> .vcp-table tr:last-child td { border-bottom: none; }
#<?php echo $uid ?> .vcp-table tr:hover td { background: #fafafa; }
#<?php echo $uid ?> .vcp-name-cell {
	display: flex;
	align-items: center;
	gap: 6px;
	max-width: 180px;
}
#<?php echo $uid ?> .vcp-swatch {
	flex: none;
	width: 9px;
	height: 9px;
	border-radius: 50%;
	border: 1px solid rgba(0,0,0,.15);
}
#<?php echo $uid ?> .vcp-name-text {
	display: flex;
	flex-direction: column;
	overflow: hidden;
}
#<?php echo $uid ?> .vcp-name {
	font-weight: 500;
	color: #333;
	overflow: hidden;
	text-overflow: ellipsis;
	white-space: nowrap;
}
#<?php echo $uid ?> .vcp-slug {
	color: #aaa;
	font-size: 11px;
	overflow: hidden;
	text-overflow: ellipsis;
	white-space: nowrap;
}
#<?php echo $uid ?> .vcp-status {
	display: inline-block;
	padding: 2px 8px;
	border-radius: 10px;
	font-size: 11px;
	font-weight: 600;
	white-space: nowrap;
}
#<?php echo $uid ?> .vcp-status-on  { background: #eafaf0; color: #1b8a4c; }
#<?php echo $uid ?> .vcp-status-off { background: #fbecec; color: #b03434; }
#<?php echo $uid ?> .vcp-updated { color: #666; white-space: nowrap; }
#<?php echo $uid ?> .vcp-actions { white-space: nowrap; }
#<?php echo $uid ?> .vcp-btn {
	display: inline-block;
	padding: 4px 6px;
	border-radius: 4px;
	font-size: 11px;
	text-decoration: none;
	border: 1px solid transparent;
}
#<?php echo $uid ?> .vcp-btn-edit { background: #5EBD3E; color: #fff; }
#<?php echo $uid ?> .vcp-btn-edit:hover { background: #4B9732; }
#<?php echo $uid ?> .vcp-empty { color: #bbb; font-style: italic; text-align: center; padding: 16px; }
#<?php echo $uid ?> .vcp-missing {
	color: #856404;
	background: #fff3cd;
	border: 1px solid #ffeeba;
	border-radius: 6px;
	padding: 10px 12px;
	font-size: 13px;
}
</style>

<div id="<?php echo $uid ?>">
	<div class="vcp-header">
		<h3><svg xmlns="http://www.w3.org/2000/svg" style="vertical-align:middle;" width="24" height="24" viewBox="0 0 28 28"><rect x="2" y="6" width="24" height="17" rx="3" fill="none" stroke="currentColor" stroke-width="1.6"/><circle cx="9" cy="14.5" r="3" fill="currentColor" opacity=".3"/><path d="M4.5 20c0-2.5 2-4 4.5-4s4.5 1.5 4.5 4" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" fill="none" opacity=".5"/><rect x="16" y="11" width="7" height="1.6" rx=".8" fill="currentColor" opacity=".4"/><rect x="16" y="14.5" width="7" height="1.6" rx=".8" fill="currentColor" opacity=".4"/><rect x="16" y="18" width="4.5" height="1.6" rx=".8" fill="currentColor" opacity=".4"/></svg> <?php echo $i18n_m('vcp_lang_Title'); ?></h3>
		<?php if ($plugin_ok): ?>
		<a class="vcp-btn-new" href="load.php?id=<?php echo VCardPro_SLUG; ?>&vc_view=edit">+ <?php echo $i18n_m('vcp_lang_New_Card'); ?></a>
		<?php endif ?>
	</div>

	<?php if (!$plugin_ok): ?>
		<p class="vcp-missing">&#9888; <?php echo $i18n_m('vcp_lang_plugin_not_active'); ?>.</p>
	<?php elseif (empty($cards)): ?>
		<p class="vcp-empty"><?php echo $i18n_m('vcp_lang_No_Cards'); ?>.</p>
	<?php else: ?>
	<div class="vcp-table-wrap">
	<table class="vcp-table">
		<tr>
			<th><?php echo $i18n_m('vcp_lang_Name'); ?></th>
			<th><?php echo $i18n_m('vcp_lang_Status'); ?></th>
			<th><?php echo $i18n_m('vcp_lang_Updated'); ?></th>
			<th style="text-align:center;"><?php echo $i18n_m('vcp_lang_Action'); ?></th>
		</tr>
		<?php foreach ($cards as $c):
			$settings = json_decode($c['settings'], true) ?: [];
			$name     = $settings['name'] ?? '';
			$name     = $name !== '' ? $name : $c['slug'];
			$name     = htmlspecialchars($name);
			$slug     = htmlspecialchars($c['slug']);
			$color    = preg_match('/^#[0-9a-fA-F]{6}$/', (string)($settings['theme_color'] ?? '')) ? $settings['theme_color'] : '#2764e7';
			$enabled  = !empty($c['enabled']);
			$updated  = !empty($c['updated']) ? date('M j, Y', (int)$c['updated']) : '&mdash;';
			$editUrl  = 'load.php?id=' . VCardPro_SLUG . '&vc_view=edit&vc_id=' . (int)$c['id'];
		?>
		<tr>
			<td>
				<div class="vcp-name-cell">
					<span class="vcp-swatch" style="background:<?php echo htmlspecialchars($color); ?>"></span>
					<span class="vcp-name-text">
						<span class="vcp-name" title="<?php echo $name; ?>"><?php echo $name; ?></span>
						<span class="vcp-slug" title="<?php echo $slug; ?>"><?php echo $slug; ?></span>
					</span>
				</div>
			</td>
			<td>
				<span class="vcp-status <?php echo $enabled ? 'vcp-status-on' : 'vcp-status-off'; ?>">
					<?php echo $enabled ? $i18n_m('vcp_lang_Enabled') : $i18n_m('vcp_lang_Disabled'); ?>
				</span>
			</td>
			<td class="vcp-updated"><?php echo $updated; ?></td>
			<td class="vcp-actions" style="text-align:center;">
				<a class="vcp-btn vcp-btn-edit" href="<?php echo $editUrl; ?>" title="<?php echo $i18n_m('vcp_lang_Edit'); ?>"><svg xmlns="http://www.w3.org/2000/svg" style="vertical-align:middle;" width="14" height="14" viewBox="0 0 16 16"><rect width="16" height="16" fill="none"/><path fill="#fff" d="M10.529 1.764a2.621 2.621 0 1 1 3.707 3.707l-.779.779L9.75 2.543zM9.043 3.25L2.657 9.636a2.96 2.96 0 0 0-.772 1.354l-.87 3.386a.5.5 0 0 0 .61.608l3.385-.869a2.95 2.95 0 0 0 1.354-.772l6.386-6.386z"/></svg></a>
			</td>
		</tr>
		<?php endforeach; ?>
	</table>
	</div>
	<?php endif; ?>
</div>
