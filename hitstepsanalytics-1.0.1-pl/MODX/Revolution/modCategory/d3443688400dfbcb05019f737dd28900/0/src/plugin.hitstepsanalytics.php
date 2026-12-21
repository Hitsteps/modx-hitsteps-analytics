/** Public-page Hitsteps loader for MODX Revolution 3.x. */
require_once MODX_CORE_PATH . 'components/hitstepsanalytics/src/AnalyticsPolicy.php';

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$path = is_string($path) ? $path : '/';
$html = (string) ($modx->resource->_output ?? '');
$contentType = $modx->resource->getOne('ContentType');
if (HitstepsAnalyticsPolicy::shouldInject([
    'tracking_enabled' => $scriptProperties['tracking_enabled'] ?? false,
    'site_code' => $scriptProperties['site_code'] ?? '',
    'method' => $_SERVER['REQUEST_METHOD'] ?? 'GET',
    'context_key' => $modx->context->key ?? '',
    'content_type' => $contentType ? (string) $contentType->get('mime_type') : '',
    'path' => $path,
    'excluded_paths' => $scriptProperties['excluded_paths'] ?? '',
    'output' => $html,
])) {
    $code = HitstepsAnalyticsPolicy::normalizeCode($scriptProperties['site_code'] ?? '');
    if ($code !== null && !HitstepsAnalyticsPolicy::hasMatchingLoader($html, $code)) {
        $modx->resource->_output = HitstepsAnalyticsPolicy::inject($html, $code);
    }
}
