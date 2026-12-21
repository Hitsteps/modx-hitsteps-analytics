<?php
/** Explicit, unchecked install-time opt-in. The code is never shown back in logs. */
$enabled = false;
$siteCode = '';
if (in_array($options[xPDOTransport::PACKAGE_ACTION] ?? null, [
    xPDOTransport::ACTION_INSTALL,
    xPDOTransport::ACTION_UPGRADE,
], true)) {
    $plugin = $modx->getObject('modPlugin', ['name' => 'Hitsteps Analytics']);
    if ($plugin) {
        $properties = $plugin->getProperties();
        $enabled = filter_var($properties['tracking_enabled'] ?? false, FILTER_VALIDATE_BOOLEAN);
        $siteCode = (string) ($properties['site_code'] ?? '');
    }
}
$checked = $enabled ? ' checked="checked"' : '';
$siteCode = htmlspecialchars($siteCode, ENT_QUOTES, 'UTF-8');
return '<p>Tracking stays off unless you opt in here with a valid Hitsteps site code.</p>'
    . '<label for="hitsteps-enable"><input type="checkbox" id="hitsteps-enable" name="enableTracking" value="1"' . $checked . ' /> '
    . 'I want to enable Hitsteps tracking on this site</label><br /><br />'
    . '<label for="hitsteps-site-code">Hitsteps site code</label><br />'
    . '<input type="text" id="hitsteps-site-code" name="siteCode" value="' . $siteCode . '" size="42" autocomplete="off" />'
    . '<p>Leave the checkbox unchecked to keep tracking off. This install choice is separate from visitor consent. Keep your site notice and consent manager in place. Hitsteps privacy settings control identity cookies and enrichment; the standard tracker may still count page views when a visitor says No or makes no choice. See the readme before enabling tracking.</p>';
